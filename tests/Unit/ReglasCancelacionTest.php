<?php

namespace Tests\Unit;

use App\Support\Reglas;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class ReglasCancelacionTest extends TestCase
{
    public function test_cliente_puede_cancelar_exactamente_dos_horas_antes(): void
    {
        $inicio = new DateTimeImmutable('2026-12-02 12:00:00', Reglas::zona());
        $ahora = new DateTimeImmutable('2026-12-02 10:00:00', Reglas::zona());

        $this->assertTrue(Reglas::puedeCancelarCliente($inicio, $ahora));
    }

    public function test_cliente_no_puede_cancelar_con_menos_de_dos_horas(): void
    {
        $inicio = new DateTimeImmutable('2026-12-02 12:00:00', Reglas::zona());
        $ahora = new DateTimeImmutable('2026-12-02 10:01:00', Reglas::zona());

        $this->assertFalse(Reglas::puedeCancelarCliente($inicio, $ahora));
    }

    public function test_administrador_no_puede_cancelar_despues_de_iniciado(): void
    {
        $inicio = new DateTimeImmutable('2026-12-02 11:00:00', Reglas::zona());
        $ahora = new DateTimeImmutable('2026-12-02 11:00:01', Reglas::zona());

        $this->assertFalse(Reglas::puedeCancelarAdmin($inicio, $ahora));
    }
}
