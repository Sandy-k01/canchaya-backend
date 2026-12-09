<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\Reserva;
use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DisponibilidadController extends Controller
{
    /**
     * RF-07: disponibilidad de las canchas en una fecha, hora por hora.
     * Estados de cada bloque: libre, ocupada, pasada, no_disponible (cancha en mantenimiento o inactiva).
     * Un día sin horario = cancha cerrada (abierta = false, sin bloques).
     */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'deporte' => ['nullable', 'string', 'max:50'],
        ]);

        $user = $request->user();
        $ahora = Reglas::ahora();
        $fecha = new DateTimeImmutable($data['fecha'].' 00:00', Reglas::zona());
        $dia = (int) $fecha->format('N');

        $canchas = Cancha::with(['horarios' => fn ($q) => $q->where('dia_semana', $dia)])
            ->when($data['deporte'] ?? null, fn ($q, $deporte) => $q->where('deporte', $deporte))
            ->orderBy('id')
            ->get();

        $reservas = Reserva::with('user:id,name')->confirmadas()
            ->where('fecha', $data['fecha'])
            ->whereIn('cancha_id', $canchas->pluck('id')->all())
            ->get()
            ->groupBy('cancha_id');

        $resultado = $canchas->map(function (Cancha $cancha) use ($reservas, $fecha, $ahora, $user) {
            $horario = $cancha->horarios->first();
            $delDia = $reservas->get($cancha->id, collect());
            $bloques = [];

            if ($horario) {
                foreach (Reglas::horasDelHorario($horario->hora_apertura, $horario->hora_cierre) as $h) {
                    $bloque = ['hora' => Reglas::horaTexto($h), 'estado' => 'libre'];

                    $reserva = $delDia->first(fn ($r) => Reglas::solapa(
                        $h, $h + 1, Reglas::hora($r->hora_inicio), Reglas::hora($r->hora_fin)
                    ));

                    if ($cancha->estado !== 'activa') {
                        $bloque['estado'] = 'no_disponible';
                    } elseif ($reserva) {
                        $bloque['estado'] = 'ocupada';
                        $bloque['mia'] = $reserva->user_id === $user->id;
                        if ($user->esAdmin()) {
                            $bloque['cliente'] = $reserva->user->name;
                        }
                    } elseif (! Reglas::esFuturo($fecha->setTime($h, 0), $ahora)) {
                        $bloque['estado'] = 'pasada';
                    }

                    $bloques[] = $bloque;
                }
            }

            return [
                'cancha' => $cancha->paraApi(false),
                'abierta' => $horario !== null,
                'apertura' => $horario ? substr($horario->hora_apertura, 0, 5) : null,
                'cierre' => $horario ? substr($horario->hora_cierre, 0, 5) : null,
                'bloques' => $bloques,
            ];
        })->values();

        return response()->json(['fecha' => $data['fecha'], 'canchas' => $resultado]);
    }
}
