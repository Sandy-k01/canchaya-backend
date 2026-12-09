<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\Reserva;
use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    // RF-09 (cliente: sus reservas) y RF-11 (administrador: reservas de un día, por defecto hoy)
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->esAdmin()) {
            $data = $request->validate(['fecha' => ['nullable', 'date_format:Y-m-d']]);
            $fecha = $data['fecha'] ?? Reglas::ahora()->format('Y-m-d');

            $reservas = Reserva::with(['cancha', 'user'])
                ->where('fecha', $fecha)
                ->orderBy('hora_inicio')->orderBy('cancha_id')
                ->get();
        } else {
            // RN-14: el cliente solo ve sus reservas
            $reservas = Reserva::with('cancha')
                ->where('user_id', $user->id)
                ->orderByDesc('fecha')->orderByDesc('hora_inicio')
                ->get();
        }

        return response()->json($reservas->map(fn ($r) => $r->paraApi($user))->values());
    }

    // RF-08: reservar cancha
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cancha_id' => ['required', 'integer', 'exists:canchas,id'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion' => ['required', 'integer', 'in:1,2'], // RN-06
        ]);

        $user = $request->user();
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
            $reserva = DB::transaction(function () use ($data, $user, $ahora, $inicio, $horaInicio, $horaFin, $inicioTexto, $finTexto) {
                // Se bloquea la fila de la cancha: dos clientes que reservan a la vez se atienden de a uno (RN-07)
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
                $futuras = Reserva::confirmadas()->where('user_id', $user->id)->futuras($ahora)->count();
                if ($futuras >= Reglas::MAX_RESERVAS_FUTURAS) {
                    $this->rechazar('reserva', 'Ya tienes 3 reservas próximas. Cancela una para reservar otra.');
                }

                return Reserva::create([
                    'user_id' => $user->id,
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

        return response()->json($reserva->load('cancha')->paraApi($user), 201);
    }

    // RF-10: cancelar reserva (cliente las suyas, administrador cualquiera)
    public function cancelar(Request $request, Reserva $reserva): JsonResponse
    {
        $user = $request->user();

        // RN-14: el cliente solo cancela sus reservas
        if (! $user->esAdmin() && $reserva->user_id !== $user->id) {
            abort(404);
        }

        $data = $request->validate([
            'motivo' => [$user->esAdmin() ? 'required' : 'nullable', 'string', 'max:255'], // RN-18
        ]);

        if ($reserva->estado !== 'confirmada') {
            $this->rechazar('reserva', 'Esta reserva ya estaba cancelada.');
        }

        $ahora = Reglas::ahora();
        $inicio = $reserva->inicio();

        if ($user->esAdmin()) {
            if (! Reglas::puedeCancelarAdmin($inicio, $ahora)) {
                $this->rechazar('reserva', 'La reserva ya comenzó y no se puede cancelar.');
            }
        } elseif (! Reglas::puedeCancelarCliente($inicio, $ahora)) {
            $this->rechazar('reserva', 'Solo puedes cancelar hasta 2 horas antes del inicio.');
        }

        $reserva->update([
            'estado' => 'cancelada',
            'cancelada_por' => $user->id,
            'motivo_cancelacion' => $data['motivo'] ?? 'Cancelada por el cliente',
            'cancelada_at' => now(),
        ]);

        return response()->json($reserva->load('cancha')->paraApi($user));
    }
}
