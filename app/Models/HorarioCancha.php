<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HorarioCancha extends Model
{
    protected $table = 'horarios_cancha';

    protected $fillable = ['cancha_id', 'dia_semana', 'hora_apertura', 'hora_cierre'];

    public function cancha()
    {
        return $this->belongsTo(Cancha::class);
    }
}
