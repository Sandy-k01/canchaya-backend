<?php

namespace App\Models;

use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'user_id', 'cancha_id', 'fecha', 'hora_inicio', 'hora_fin', 'monto', 'estado',
        'cancelada_por', 'motivo_cancelacion', 'cancelada_at',
    ];

    protected $casts = ['fecha' => 'date:Y-m-d', 'cancelada_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cancha()
    {
        return $this->belongsTo(Cancha::class);
    }

    public function scopeConfirmadas($query)
    {
        return $query->where('estado', 'confirmada');
    }

    /** Reservas que todavía no empezaron (según la hora de La Paz). */
    public function scopeFuturas($query, DateTimeImmutable $ahora)
    {
        $hoy = $ahora->format('Y-m-d');

        return $query->where(function ($q) use ($hoy, $ahora) {
            $q->where('fecha', '>', $hoy)
                ->orWhere(fn ($q2) => $q2->where('fecha', $hoy)->where('hora_inicio', '>', $ahora->format('H:i:s')));
        });
    }

    public function inicio(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->fecha->format('Y-m-d').' '.substr($this->hora_inicio, 0, 5), Reglas::zona());
    }

    public function fin(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->fecha->format('Y-m-d').' '.substr($this->hora_fin, 0, 5), Reglas::zona());
    }

    /** Representación para la API, según quién la mira. Requiere cancha (y user si es administrador). */
    public function paraApi(User $quien): array
    {
        $ahora = Reglas::ahora();
        $inicio = $this->inicio();

        $fase = match (true) {
            $this->estado === 'cancelada' => 'cancelada',
            $this->fin() <= $ahora => 'finalizada',
            default => 'proxima',
        };

        $cancelable = $this->estado === 'confirmada' && ($quien->esAdmin()
            ? Reglas::puedeCancelarAdmin($inicio, $ahora)
            : Reglas::puedeCancelarCliente($inicio, $ahora));

        $datos = [
            'id' => $this->id,
            'fecha' => $this->fecha->format('Y-m-d'),
            'hora_inicio' => substr($this->hora_inicio, 0, 5),
            'hora_fin' => substr($this->hora_fin, 0, 5),
            'duracion' => Reglas::hora($this->hora_fin) - Reglas::hora($this->hora_inicio),
            'monto' => (float) $this->monto,
            'estado' => $this->estado,
            'fase' => $fase,
            'cancelable' => $cancelable,
            'motivo_cancelacion' => $this->motivo_cancelacion,
            'cancelada_por_rol' => ($this->estado === 'cancelada' && $this->cancelada_por)
                ? ((int) $this->cancelada_por === (int) $this->user_id ? 'cliente' : 'administrador')
                : null,
            'cancha' => $this->cancha ? [
                'id' => $this->cancha->id,
                'nombre' => $this->cancha->nombre,
                'deporte' => $this->cancha->deporte,
            ] : null,
        ];

        if ($quien->esAdmin() && $this->relationLoaded('user')) {
            $datos['cliente'] = ['id' => $this->user->id, 'name' => $this->user->name, 'telefono' => $this->user->telefono];
        }

        return $datos;
    }
}
