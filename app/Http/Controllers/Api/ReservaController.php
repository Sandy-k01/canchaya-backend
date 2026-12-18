<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\Reserva;
use App\Models\User;
use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservaController extends Controller
{
    /**
     * RF-09 (cliente: sus reservas) y RF-11 (administrador: reservas de todos).
     * Buscador: fecha o rango (desde/hasta), tipo de cancha (deporte), cancha, estado y,
     * solo para el administrador, cliente (nombre o correo).
     * Sin filtros de fecha se devuelven todas las reservas (hasta 1000, las más próximas primero).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'fecha' => ['nullable', 'date_format:Y-m-d'],
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d'],
            'deporte' => ['nullable', 'string', 'max:50'],
            'cancha_id' => ['nullable', 'integer'],
            'cliente' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', Rule::in(['confirmada', 'cancelada', 'todas'])],
        ]);

        $desde = $data['desde'] ?? $data['fecha'] ?? null;
        $hasta = $data['hasta'] ?? $data['fecha'] ?? $desde;

        if ($desde && $hasta) {
            if ($hasta < $desde) {
                $this->rechazar('hasta', 'La fecha final debe ser igual o posterior a la inicial.');
            }
            if ((new DateTimeImmutable($desde))->diff(new DateTimeImmutable($hasta))->days > 366) {
                $this->rechazar('hasta', 'El rango máximo es de un año.');
            }
        }

        $consulta = Reserva::with(['cancha', 'user']);

        // RN-14: el cliente solo ve sus reservas
        if (! $user->esAdmin()) {
            $consulta->where('user_id', $user->id);
        }
        if ($desde) {
            $consulta->where('fecha', '>=', $desde);
        }
        if ($hasta) {
            $consulta->where('fecha', '<=', $hasta);
        }
        if (! empty($data['deporte'])) {
            $consulta->whereHas('cancha', fn ($q) => $q->where('deporte', $data['deporte']));
        }
        if (! empty($data['cancha_id'])) {
            $consulta->where('cancha_id', $data['cancha_id']);
        }
        if (! empty($data['estado']) && $data['estado'] !== 'todas') {
            $consulta->where('estado', $data['estado']);
        }
        if ($user->esAdmin() && ! empty($data['cliente'])) {
            $patron = Reglas::patronBusqueda($data['cliente']);
            $consulta->whereHas('user', function ($u) use ($patron) {
                $u->where(function ($q) use ($patron) {
                    $q->whereRaw('LOWER(name) LIKE ?', [$patron])->orWhereRaw('LOWER(email) LIKE ?', [$patron]);
                });
            });
        }

        $consulta = $user->esAdmin()
            ? $consulta->orderBy('fecha')->orderBy('hora_inicio')->orderBy('cancha_id')
            : $consulta->orderByDesc('fecha')->orderByDesc('hora_inicio');

        return response()->json($consulta->limit(1000)->get()->map(fn ($r) => $r->paraApi($user))->values());
    }

    // RF-08: reservar cancha. El administrador reserva a nombre de un cliente (user_id).
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $esAdmin = $user->esAdmin();

        $data = $request->validate([
            'cancha_id' => ['required', 'integer', 'exists:canchas,id'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion' => ['required', 'integer', 'in:1,2'], // RN-06
            'user_id' => $esAdmin
                ? ['required', 'integer', Rule::exists('users', 'id')->where('rol', 'cliente')]
                : ['prohibited'],
        ]);

        $titular = $esAdmin ? User::findOrFail($data['user_id']) : $user;
        $ahora = Reglas::ahora();

        // RN-06: empieza en hora exacta
        $horaInicio = Reglas::horaExacta($data['hora_inicio']);
        if ($horaInicio === null) {
            $this->rechazar('hora_inicio', 'La reserva debe empezar en una hora exacta, por ejemplo 19:00.');
        }

        $horaFin = $horaInicio + (int) $data['duracion'];
        if ($horaFin > 24) {
            $this->rechazar('duracion', 'La reserva no puede pasar de medianoche.');
        }

        // RN-09: no se reserva en el pasado
        $inicio = new DateTimeImmutable($data['fecha'].' '.$data['hora_inicio'], Reglas::zona());
        if (! Reglas::esFuturo($inicio, $ahora)) {
            $this->rechazar('fecha', 'No se puede reservar un horario que ya pasó.');
        }

        $inicioTexto = Reglas::horaTexto($horaInicio).':00';
        $finTexto = Reglas::horaTexto($horaFin).':00';

        try {
            $reserva = DB::transaction(function () use ($data, $titular, $esAdmin, $ahora, $inicio, $horaInicio, $horaFin, $inicioTexto, $finTexto) {
                // Se bloquea la fila de la cancha: dos reservas a la vez se atienden de a una (RN-07)
                $cancha = Cancha::whereKey($data['cancha_id'])->lockForUpdate()->firstOrFail();

                // RN-08: solo las canchas activas se reservan
                if ($cancha->estado !== 'activa') {
                    $this->rechazar('cancha_id', 'Esta cancha no está disponible para reservas.');
                }

                // RN-05: dentro del horario de la cancha ese día
                $horario = $cancha->horarios()->where('dia_semana', (int) $inicio->format('N'))->first();
                if (! $horario) {
                    $this->rechazar('fecha', 'La cancha está cerrada ese día.');
                }
                if (! Reglas::dentroDelHorario($horaInicio, $horaFin, $horario->hora_apertura, $horario->hora_cierre)) {
                    $this->rechazar('hora_inicio', sprintf(
                        'Ese horario queda fuera del horario de la cancha (%s a %s).',
                        substr($horario->hora_apertura, 0, 5),
                        substr($horario->hora_cierre, 0, 5)
                    ));
                }

                // RN-07: sin solapes de reservas confirmadas
                $ocupada = Reserva::confirmadas()
                    ->where('cancha_id', $cancha->id)
                    ->where('fecha', $data['fecha'])
                    ->where('hora_inicio', '<', $finTexto)
                    ->where('hora_fin', '>', $inicioTexto)
                    ->exists();
                if ($ocupada) {
                    $this->rechazar('hora_inicio', 'Esa cancha ya está reservada en ese horario.');
                }

                // RN-10: máximo 3 reservas confirmadas futuras por cliente
                $futuras = Reserva::confirmadas()->where('user_id', $titular->id)->futuras($ahora)->count();
                if ($futuras >= Reglas::MAX_RESERVAS_FUTURAS) {
                    $this->rechazar('reserva', $esAdmin
                        ? 'Ese cliente ya tiene 3 reservas próximas.'
                        : 'Ya tienes 3 reservas próximas. Cancela una para reservar otra.');
                }

                return Reserva::create([
                    'user_id' => $titular->id,
                    'cancha_id' => $cancha->id,
                    'fecha' => $data['fecha'],
                    'hora_inicio' => $inicioTexto,
                    'hora_fin' => $finTexto,
                    'monto' => Reglas::monto((float) $cancha->precio_hora, (int) $data['duracion']), // RN-12
                    'estado' => 'confirmada',
                ]);
            });
        } catch (QueryException $e) {
            // Última defensa: el índice único de la base de datos rechazó un choque de horario
            $this->rechazar('hora_inicio', 'Esa cancha ya está reservada en ese horario.');
        }

        return response()->json($reserva->load(['cancha', 'user'])->paraApi($user), 201);
    }

    // RF-10: cancelar reserva (cliente las suyas, administrador cualquiera). El motivo es obligatorio.
    public function cancelar(Request $request, Reserva $reserva): JsonResponse
    {
        $user = $request->user();

        // RN-14: el cliente solo cancela sus reservas
        if (! $user->esAdmin() && $reserva->user_id !== $user->id) {
            abort(404);
        }

        $data = $request->validate([
            'motivo' => ['required', 'string', 'min:3', 'max:255'], // RN-18
        ], [
            'motivo.required' => 'El motivo es obligatorio',
            'motivo.min' => 'El motivo debe tener al menos 3 caracteres',
            'motivo.max' => 'El motivo no puede superar 255 caracteres',
        ]);

        if ($reserva->estado !== 'confirmada') {
            $this->rechazar('reserva', 'La reserva ya está cancelada');
        }

        $ahora = Reglas::ahora();
        $inicio = $reserva->inicio();

        if ($user->esAdmin()) {
            if (! Reglas::puedeCancelarAdmin($inicio, $ahora)) {
                $this->rechazar('reserva', 'La reserva ya comenzó y no se puede cancelar.');
            }
        } elseif (! Reglas::puedeCancelarCliente($inicio, $ahora)) {
            $this->rechazar('reserva', 'No se puede cancelar con menos de 2 horas de anticipación');
        }

        $actualizadas = $reserva->newQuery()
            ->whereKey($reserva->getKey())
            ->where('estado', 'confirmada')
            ->update([
                'estado' => 'cancelada',
                'cancelada_por' => $user->id,
                'motivo_cancelacion' => trim($data['motivo']),
                'cancelada_at' => now(),
            ]);

        if ($actualizadas === 0) {
            $this->rechazar('reserva', 'La reserva ya está cancelada');
        }

        $reserva->refresh();

        return response()->json($reserva->load('cancha')->paraApi($user));
    }
}
