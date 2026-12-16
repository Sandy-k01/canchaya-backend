<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\Reserva;
use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * RF-12: ocupación por cancha en un rango de fechas (por defecto, la semana actual).
     * ocupación = horas reservadas / horas disponibles según el horario de cada día.
     */
    public function ocupacion(Request $request): JsonResponse
    {
        $this->soloAdmin($request);

        $data = $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => ['nullable', 'date_format:Y-m-d'],
            'deporte' => ['nullable', 'string', 'max:50'],
            'cancha_id' => ['nullable', 'integer'],
        ]);

        $hoy = Reglas::ahora()->setTime(0, 0);
        $desde = isset($data['desde'])
            ? new DateTimeImmutable($data['desde'].' 00:00', Reglas::zona())
            : $hoy->modify('monday this week');
        $hasta = isset($data['hasta'])
            ? new DateTimeImmutable($data['hasta'].' 00:00', Reglas::zona())
            : $desde->modify('+6 days');

        if ($hasta < $desde) {
            $this->rechazar('hasta', 'La fecha final debe ser igual o posterior a la inicial.');
        }
        if ($desde->diff($hasta)->days > 92) {
            $this->rechazar('hasta', 'El rango máximo es de 3 meses.');
        }

        $canchas = Cancha::with('horarios')->activas()
            ->when($data['deporte'] ?? null, fn ($q, $deporte) => $q->where('deporte', $deporte))
            ->when($data['cancha_id'] ?? null, fn ($q, $id) => $q->where('id', $id))
            ->orderBy('id')->get();
        $reservas = Reserva::confirmadas()
            ->whereIn('cancha_id', $canchas->pluck('id')->all())
            ->whereBetween('fecha', [$desde->format('Y-m-d'), $hasta->format('Y-m-d')])
            ->get()
            ->groupBy('cancha_id');

        $filas = $canchas->map(function (Cancha $cancha) use ($desde, $hasta, $reservas) {
            $disponibles = 0;
            for ($d = $desde; $d <= $hasta; $d = $d->modify('+1 day')) {
                $horario = $cancha->horarios->firstWhere('dia_semana', (int) $d->format('N'));
                if ($horario) {
                    $disponibles += Reglas::hora($horario->hora_cierre) - Reglas::hora($horario->hora_apertura);
                }
            }

            $delRango = $reservas->get($cancha->id, collect());
            $reservadas = $delRango->sum(fn ($r) => Reglas::hora($r->hora_fin) - Reglas::hora($r->hora_inicio));

            return [
                'id' => $cancha->id,
                'nombre' => $cancha->nombre,
                'deporte' => $cancha->deporte,
                'horas_disponibles' => $disponibles,
                'horas_reservadas' => $reservadas,
                'ocupacion' => $disponibles > 0 ? round($reservadas * 100 / $disponibles, 1) : 0.0,
                'ingresos' => (float) $delRango->sum('monto'),
            ];
        })->values();

        $disponibles = $filas->sum('horas_disponibles');
        $reservadas = $filas->sum('horas_reservadas');

        return response()->json([
            'desde' => $desde->format('Y-m-d'),
            'hasta' => $hasta->format('Y-m-d'),
            'canchas' => $filas,
            'total' => [
                'horas_disponibles' => $disponibles,
                'horas_reservadas' => $reservadas,
                'ocupacion' => $disponibles > 0 ? round($reservadas * 100 / $disponibles, 1) : 0.0,
                'ingresos' => (float) $filas->sum('ingresos'),
            ],
        ]);
    }
}
