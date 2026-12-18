<?php

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Reglas de negocio de CanchaYa que no dependen de la base de datos.
 * Se mantienen aquí, en un solo lugar, para poder explicarlas y probarlas:
 *   RN-05 horario por cancha y día        RN-06 reserva en hora exacta, de 1 o 2 horas
 *   RN-07 sin solapes                     RN-09 no se reserva en el pasado
 *   RN-11 el cliente cancela hasta 2 horas antes; el administrador, hasta el inicio
 *   RN-12 monto = precio por hora x horas
 */
class Reglas
{
    public const ZONA = 'America/La_Paz';
    public const MAX_RESERVAS_FUTURAS = 3; // RN-10
    public const HORAS_ANTICIPACION_CANCELAR = 2; // RN-11

    public static function zona(): DateTimeZone
    {
        return new DateTimeZone(self::ZONA);
    }

    public static function ahora(): DateTimeImmutable
    {
        // Solo en el entorno de pruebas BDD se permite fijar el reloj
        $fijo = function_exists('env') && env('APP_ENV') === 'bdd' ? env('CANCHAYA_AHORA') : null;

        return new DateTimeImmutable($fijo ?: 'now', self::zona());
    }

    /** Hora (0-23) de un texto 'H:i' o 'H:i:s'. */
    public static function hora(string $texto): int
    {
        return (int) substr($texto, 0, 2);
    }

    /** Devuelve la hora si el texto 'H:i' es una hora exacta (minutos 00); si no, null. RN-06. */
    public static function horaExacta(string $texto): ?int
    {
        return substr($texto, 3, 2) === '00' ? self::hora($texto) : null;
    }

    /** Horas de inicio de cada bloque de 1 hora dentro de un horario. RN-05. */
    public static function horasDelHorario(string $apertura, string $cierre): array
    {
        $horas = [];
        for ($h = self::hora($apertura); $h < self::hora($cierre); $h++) {
            $horas[] = $h;
        }

        return $horas;
    }

    /** Dos rangos [ini, fin) se solapan si cada uno empieza antes de que termine el otro. RN-07. */
    public static function solapa(int $ini1, int $fin1, int $ini2, int $fin2): bool
    {
        return $ini1 < $fin2 && $fin1 > $ini2;
    }

    /** La reserva [ini, fin) cabe dentro del horario de apertura y cierre. RN-05. */
    public static function dentroDelHorario(int $ini, int $fin, string $apertura, string $cierre): bool
    {
        return $ini >= self::hora($apertura) && $fin <= self::hora($cierre);
    }

    /** RN-09: el bloque debe empezar después de este momento. */
    public static function esFuturo(DateTimeImmutable $inicio, DateTimeImmutable $ahora): bool
    {
        return $inicio > $ahora;
    }

    /** RN-11: el cliente cancela hasta 2 horas antes del inicio (inclusive). */
    public static function puedeCancelarCliente(DateTimeImmutable $inicio, DateTimeImmutable $ahora): bool
    {
        $limite = $inicio->modify('-'.self::HORAS_ANTICIPACION_CANCELAR.' hours');

        return $ahora <= $limite;
    }

    /** RN-11: el administrador cancela hasta el momento de inicio. */
    public static function puedeCancelarAdmin(DateTimeImmutable $inicio, DateTimeImmutable $ahora): bool
    {
        return $ahora < $inicio;
    }

    /** RN-12 */
    public static function monto(float $precioHora, int $horas): float
    {
        return round($precioHora * $horas, 2);
    }

    /** Patrón LIKE en minúsculas para buscar texto sin que % y _ del usuario actúen como comodines. */
    public static function patronBusqueda(string $texto): string
    {
        return '%'.addcslashes(mb_strtolower(trim($texto)), '\\%_').'%';
    }

    public static function horaTexto(int $hora): string
    {
        return sprintf('%02d:00', $hora);
    }
}
