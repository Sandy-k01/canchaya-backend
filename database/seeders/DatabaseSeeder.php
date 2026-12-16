<?php

namespace Database\Seeders;

use App\Models\Cancha;
use App\Models\HorarioCancha;
use App\Models\Reserva;
use App\Models\User;
use App\Support\Reglas;
use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Datos de demostración de CanchaYa: usuarios, las 6 canchas con su horario semanal
 * y algunas reservas en los próximos días. Se puede repetir sin duplicar canchas ni usuarios.
 *   php artisan db:seed
 * Para empezar de cero (borra todo):  php artisan migrate:fresh --seed
 *
 * Las contraseñas NO están en el código: se leen de SEED_ADMIN_PASSWORD y SEED_CLIENT_PASSWORD
 * (archivo .env, que no se sube al repositorio). Si no están definidas, se generan al azar y se
 * muestran en la consola una sola vez.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $claveAdmin = $this->clave('SEED_ADMIN_PASSWORD', 'administrador');
        $claveCliente = $this->clave('SEED_CLIENT_PASSWORD', 'clientes');

        $this->usuario('admin@canchaya.com', 'Administrador', 'admin', $claveAdmin);
        $ana = $this->usuario('ana@correo.com', 'Ana Quispe', 'cliente', $claveCliente, '70000000');
        $carlos = $this->usuario('carlos@correo.com', 'Carlos Mamani', 'cliente', $claveCliente, '71111111');
        $lucia = $this->usuario('lucia@correo.com', 'Lucía Flores', 'cliente', $claveCliente, '72222222');

        // Las 2 canchas genéricas de la etapa 1 se reemplazan por las 6 canchas del complejo
        Cancha::whereIn('nombre', ['Cancha 1', 'Cancha 2'])->doesntHave('reservas')->delete();

        // nombre, deporte, superficie, jugadores, precio, ambiente, descripción, imagen, horario entre semana, fin de semana, cierra el lunes
        $canchas = [
            ['Fútbol 1', 'Fútbol', 'Césped sintético', 14, 120, 'aire_libre', 'Cancha de fútbol de césped sintético, al aire libre.', '/canchas/futbol-1.svg', [14, 23], [8, 23], false],
            ['Fútbol 2', 'Fútbol', 'Piso de salón', 14, 120, 'cubierta', 'Cancha de fútbol de salón, cubierta: se juega sin depender del clima.', '/canchas/futbol-2.svg', [14, 23], [8, 23], false],
            ['Básquet 1', 'Básquet', 'Cemento pulido', 10, 90, 'aire_libre', 'Cancha de básquet de cemento pulido, al aire libre.', '/canchas/basquet-1.svg', [15, 22], [9, 21], false],
            ['Básquet 2', 'Básquet', 'Parquet', 10, 90, 'cubierta', 'Cancha de básquet en salón cubierto, con piso de parquet.', '/canchas/basquet-2.svg', [15, 22], [9, 21], true],
            ['Tenis 1', 'Tenis', 'Arcilla', 4, 70, 'aire_libre', 'Cancha de tenis de arcilla, al aire libre.', '/canchas/tenis-1.svg', [7, 19], [7, 19], false],
            ['Tenis 2', 'Tenis', 'Arcilla', 4, 70, 'cubierta', 'Cancha de tenis de arcilla, bajo techo.', '/canchas/tenis-2.svg', [7, 19], [7, 19], false],
        ];

        $porNombre = [];
        foreach ($canchas as [$nombre, $deporte, $superficie, $jugadores, $precio, $ambiente, $descripcion, $imagen, $semana, $finde, $cierraLunes]) {
            $cancha = Cancha::updateOrCreate(['nombre' => $nombre], [
                'deporte' => $deporte,
                'superficie' => $superficie,
                'capacidad' => $jugadores,
                'precio_hora' => $precio,
                'estado' => 'activa',
                'ambiente' => $ambiente,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
            ]);

            for ($dia = 1; $dia <= 7; $dia++) {
                if ($dia === 1 && $cierraLunes) {
                    HorarioCancha::where(['cancha_id' => $cancha->id, 'dia_semana' => 1])->delete();
                    continue;
                }
                [$abre, $cierra] = $dia >= 6 ? $finde : $semana;
                HorarioCancha::updateOrCreate(
                    ['cancha_id' => $cancha->id, 'dia_semana' => $dia],
                    ['hora_apertura' => Reglas::horaTexto($abre), 'hora_cierre' => Reglas::horaTexto($cierra)]
                );
            }

            $porNombre[$nombre] = $cancha;
        }

        // Reservas de demostración (día relativo a hoy, cancha, hora, duración).
        // Ana queda con una sola reserva para poder probar el flujo de reservar (límite de 3, RN-10).
        $hoy = Reglas::ahora()->setTime(0, 0);
        $demo = [
            [$carlos, 0, 'Fútbol 1', 21, 1],
            [$carlos, 1, 'Fútbol 1', 19, 2],
            [$carlos, 2, 'Básquet 1', 18, 1],
            [$lucia, 0, 'Tenis 2', 17, 1],
            [$lucia, 1, 'Fútbol 2', 20, 1],
            [$lucia, 1, 'Tenis 2', 16, 2],
            [$ana, 2, 'Tenis 1', 10, 1],
        ];
        foreach ($demo as [$usuario, $dias, $nombre, $hora, $duracion]) {
            $this->reservar($usuario, $porNombre[$nombre], $hoy->modify("+{$dias} days"), $hora, $duracion);
        }
    }

    /** Lee la contraseña del .env; si no existe, genera una al azar y la muestra una vez. */
    private function clave(string $variable, string $quien): string
    {
        $valor = env($variable);
        if ($valor) {
            return $valor;
        }

        $valor = Str::password(14, true, true, false);
        $this->command?->warn("Contraseña generada para {$quien}: {$valor}  (para fijarla, define {$variable} en .env)");

        return $valor;
    }

    private function usuario(string $email, string $nombre, string $rol, string $clave, ?string $telefono = null): User
    {
        return User::updateOrCreate(['email' => $email], [
            'name' => $nombre,
            'rol' => $rol,
            'telefono' => $telefono,
            'password' => Hash::make($clave),
        ]);
    }

    /** Crea la reserva solo si respeta el horario, es futura y no se solapa con otra. */
    private function reservar(User $usuario, Cancha $cancha, DateTimeImmutable $dia, int $hora, int $duracion): void
    {
        $horario = HorarioCancha::where('cancha_id', $cancha->id)->where('dia_semana', (int) $dia->format('N'))->first();
        if (! $horario || ! Reglas::dentroDelHorario($hora, $hora + $duracion, $horario->hora_apertura, $horario->hora_cierre)) {
            return;
        }
        if (! Reglas::esFuturo($dia->setTime($hora, 0), Reglas::ahora())) {
            return;
        }

        $inicio = Reglas::horaTexto($hora).':00';
        $fin = Reglas::horaTexto($hora + $duracion).':00';

        $ocupada = Reserva::confirmadas()->where('cancha_id', $cancha->id)->where('fecha', $dia->format('Y-m-d'))
            ->where('hora_inicio', '<', $fin)->where('hora_fin', '>', $inicio)->exists();
        if ($ocupada) {
            return;
        }

        Reserva::create([
            'user_id' => $usuario->id,
            'cancha_id' => $cancha->id,
            'fecha' => $dia->format('Y-m-d'),
            'hora_inicio' => $inicio,
            'hora_fin' => $fin,
            'monto' => Reglas::monto((float) $cancha->precio_hora, $duracion),
            'estado' => 'confirmada',
        ]);
    }
}
