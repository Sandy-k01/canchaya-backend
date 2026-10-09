<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancha extends Model
{
    protected $fillable = ['nombre', 'deporte', 'precio_hora', 'estado'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }
}
