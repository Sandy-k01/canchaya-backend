<?php

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\HorarioCancha;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/** Datos mínimos para los escenarios BDD. Solo corre en el entorno bdd. */
class BddSeeder extends Seeder
{
    public function run(): void
    {
        $clave = env('BDD_PASSWORD');
        if (! app()->environment('bdd') || ! $clave) {
            throw new RuntimeException('BddSeeder solo se usa desde las pruebas BDD.');
        }

        foreach (['ana' => 'Ana Quispe', 'luis' => 'Luis Mamani', 'diego' => 'Diego Choque'] as $alias => $nombre) {
            User::create(['name' => $nombre, 'email' => "{$alias}@bdd.test", 'rol' => 'cliente', 'password' => Hash::make($clave)]);
        }

        // nombre, deporte, horario entre semana, fin de semana, días cerrados (1 = lunes)
        $canchas = [
            ['Fútbol 1', 'Fútbol', [14, 23], [8, 23], []],
            ['Fútbol 2', 'Fútbol', [14, 23], [8, 23], []],
            ['Básquet 1', 'Básquet', [15, 22], [9, 21], []],
            ['Básquet 2', 'Básquet', [15, 22], [9, 21], [1]],
            ['Tenis 1', 'Tenis', [7, 19], [7, 19], []],
            ['Tenis 2', 'Tenis', [7, 19], [7, 19], []],
        ];
        foreach ($canchas as [$nombre, $deporte, $semana, $finde, $cerrados]) {
            $cancha = Cancha::create(['nombre' => $nombre, 'deporte' => $deporte, 'precio_hora' => 70, 'estado' => 'activa']);
            for ($dia = 1; $dia <= 7; $dia++) {
                if (in_array($dia, $cerrados, true)) {
                    continue;
                }
                [$abre, $cierra] = $dia >= 6 ? $finde : $semana;
                HorarioCancha::create([
                    'cancha_id' => $cancha->id,
                    'dia_semana' => $dia,
                    'hora_apertura' => sprintf('%02d:00', $abre),
                    'hora_cierre' => sprintf('%02d:00', $cierra),
                ]);
            }
        }
    }
}
