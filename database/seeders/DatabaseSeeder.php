<?php

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@canchaya.com',
            'rol' => 'admin',
            'password' => Hash::make('admin12345'),
        ]);

        User::create([
            'name' => 'Ana Quispe',
            'email' => 'ana@correo.com',
            'telefono' => '70000000',
            'rol' => 'cliente',
            'password' => Hash::make('cliente12345'),
        ]);

        Cancha::create(['nombre' => 'Cancha 1', 'deporte' => 'Fútbol', 'precio_hora' => 120, 'estado' => 'activa']);
        Cancha::create(['nombre' => 'Cancha 2', 'deporte' => 'Básquet', 'precio_hora' => 90, 'estado' => 'activa']);
    }
}
