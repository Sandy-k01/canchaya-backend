<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $fillable = ['nombre', 'deporte', 'superficie', 'capacidad', 'precio_hora', 'estado', 'ambiente', 'descripcion', 'imagen'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function horarios()
    {
        return $this->hasMany(HorarioCancha::class)->orderBy('dia_semana');
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    /** Representación para la API. Si se pide con horarios, la relación debe estar cargada. */
    public function paraApi(bool $conHorarios = true): array
    {
        $datos = [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'deporte' => $this->deporte,
            'superficie' => $this->superficie,
            'capacidad' => $this->capacidad,
            'precio_hora' => (float) $this->precio_hora,
            'estado' => $this->estado,
            'ambiente' => $this->ambiente ?? 'aire_libre',
            'descripcion' => $this->descripcion,
            'imagen' => $this->imagen,
        ];

        if ($conHorarios) {
            $datos['horarios'] = $this->horarios->map(fn ($h) => [
                'dia_semana' => (int) $h->dia_semana,
                'hora_apertura' => substr($h->hora_apertura, 0, 5),
                'hora_cierre' => substr($h->hora_cierre, 0, 5),
            ])->values()->all();
        }

        return $datos;
    }
}
