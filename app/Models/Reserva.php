<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'user_id', 'cancha_id', 'fecha', 'hora_inicio', 'hora_fin', 'monto', 'estado',
    ];

    protected $casts = ['fecha' => 'date'];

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
}
