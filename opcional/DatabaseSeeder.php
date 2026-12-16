<?php

// OPCIONAL (no probado en PHP): copiar a database/seeders/DatabaseSeeder.php y ejecutar
// php artisan db:seed. Carga las 6 canchas del complejo en la aplicación de la etapa 1.
// Se puede repetir sin duplicar datos.

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@canchaya.com'], [
            'name' => 'Administrador',
            'rol' => 'admin',
            'password' => Hash::make('CAMBIAR_CLAVE_ADMIN'),
        ]);

        User::updateOrCreate(['email' => 'ana@correo.com'], [
            'name' => 'Ana Quispe',
            'telefono' => '70000000',
            'rol' => 'cliente',
            'password' => Hash::make('CAMBIAR_CLAVE_CLIENTE'),
        ]);

        // Las 2 canchas genéricas de la etapa 1 se reemplazan por las 6 canchas del complejo.
        Cancha::whereIn('nombre', ['Cancha 1', 'Cancha 2'])->delete();

        $canchas = [
            ['Fútbol 1', 'Fútbol', 120], ['Fútbol 2', 'Fútbol', 120],
            ['Básquet 1', 'Básquet', 90], ['Básquet 2', 'Básquet', 90],
            ['Tenis 1', 'Tenis', 70],     ['Tenis 2', 'Tenis', 70],
        ];

        foreach ($canchas as [$nombre, $deporte, $precio]) {
            Cancha::updateOrCreate(
                ['nombre' => $nombre],
                ['deporte' => $deporte, 'precio_hora' => $precio, 'estado' => 'activa']
            );
        }
    }
}
