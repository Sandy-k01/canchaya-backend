<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cancha;
use App\Models\HorarioCancha;
use App\Models\Reserva;
use App\Support\Reglas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CanchaController extends Controller
{
    // RF-06: lista de canchas con su horario semanal
    public function index(): JsonResponse
    {
        $canchas = Cancha::with('horarios')->orderBy('id')->get();

        return response()->json($canchas->map(fn ($c) => $c->paraApi())->values());
    }

    // HU-14: detalle de una cancha
    public function show(Cancha $cancha): JsonResponse
    {
        return response()->json($cancha->load('horarios')->paraApi());
    }

    // RF-03: registrar cancha (solo administrador)
    public function store(Request $request): JsonResponse
    {
        $this->soloAdmin($request);
        $data = $request->validate($this->reglas());

        $cancha = Cancha::create($data);

        return response()->json($cancha->load('horarios')->paraApi(), 201);
    }

    // RF-04: actualizar cancha y su estado (solo administrador)
    public function update(Request $request, Cancha $cancha): JsonResponse
    {
        $this->soloAdmin($request);
        $data = $request->validate($this->reglas($cancha));

        // RN-13: una cancha con reservas futuras no pasa a mantenimiento ni a inactiva
        if ($data['estado'] !== 'activa' && $cancha->estado === 'activa') {
            $hayFuturas = Reserva::confirmadas()->where('cancha_id', $cancha->id)->futuras(Reglas::ahora())->exists();
            if ($hayFuturas) {
                $this->rechazar('estado', 'La cancha tiene reservas futuras confirmadas. Cancélalas antes de cambiar su estado.');
            }
        }

        $cancha->update($data);

        return response()->json($cancha->load('horarios')->paraApi());
    }

    // RF-05: definir horarios de una cancha (solo administrador). Un día sin horario = cancha cerrada.
    public function horarios(Request $request, Cancha $cancha): JsonResponse
    {
        $this->soloAdmin($request);

        $data = $request->validate([
            'horarios' => ['present', 'array', 'max:7'],
            'horarios.*.dia_semana' => ['required', 'integer', 'between:1,7', 'distinct'],
            'horarios.*.hora_apertura' => ['required', 'date_format:H:i'],
            'horarios.*.hora_cierre' => ['required', 'date_format:H:i'],
        ]);

        $nuevos = [];
        foreach ($data['horarios'] as $h) {
            $apertura = Reglas::horaExacta($h['hora_apertura']);
            $cierre = Reglas::horaExacta($h['hora_cierre']);

            if ($apertura === null || $cierre === null) {
                $this->rechazar('horarios', 'La apertura y el cierre deben ser horas exactas, por ejemplo 14:00.');
            }
            if ($cierre <= $apertura) {
                $this->rechazar('horarios', 'El cierre debe ser posterior a la apertura.');
            }
            $nuevos[(int) $h['dia_semana']] = [$apertura, $cierre];
        }

        // RN-15: no se cambia un horario si deja reservas confirmadas fuera de él
        $futuras = Reserva::confirmadas()->where('cancha_id', $cancha->id)->futuras(Reglas::ahora())->get();
        foreach ($futuras as $r) {
            $dia = (int) $r->fecha->format('N');
            $ini = Reglas::hora($r->hora_inicio);
            $fin = Reglas::hora($r->hora_fin);

            if (! isset($nuevos[$dia]) || $ini < $nuevos[$dia][0] || $fin > $nuevos[$dia][1]) {
                $this->rechazar('horarios', sprintf(
                    'La reserva del %s a las %s quedaría fuera del horario. Cancélala antes de cambiarlo.',
                    $r->fecha->format('d/m/Y'),
                    substr($r->hora_inicio, 0, 5)
                ));
            }
        }

        DB::transaction(function () use ($cancha, $data) {
            $cancha->horarios()->delete();
            foreach ($data['horarios'] as $h) {
                HorarioCancha::create([
                    'cancha_id' => $cancha->id,
                    'dia_semana' => $h['dia_semana'],
                    'hora_apertura' => $h['hora_apertura'],
                    'hora_cierre' => $h['hora_cierre'],
                ]);
            }
        });

        return response()->json($cancha->load('horarios')->paraApi());
    }

    private function reglas(?Cancha $cancha = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('canchas', 'nombre')->ignore($cancha?->id)], // RN-04
            'deporte' => ['required', 'string', 'max:50'],
            'superficie' => ['nullable', 'string', 'max:40'],
            'capacidad' => ['nullable', 'integer', 'between:1,100'],
            'precio_hora' => ['required', 'numeric', 'gt:0', 'max:99999'], // RN-04
            'estado' => ['required', Rule::in(['activa', 'mantenimiento', 'inactiva'])],
            'ambiente' => ['sometimes', Rule::in(['aire_libre', 'cubierta'])],
            'descripcion' => ['nullable', 'string', 'max:500'],
            // ruta del sitio (/canchas/futbol-1.svg) o dirección completa de una imagen
            'imagen' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)\S+$/'],
        ];
    }
}
