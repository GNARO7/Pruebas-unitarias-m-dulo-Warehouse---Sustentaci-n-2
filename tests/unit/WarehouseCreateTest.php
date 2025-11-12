<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseCreateTest extends TestCase
{
    public function test_crear_almacen_valido(): void
    {
        $w = Warehouse::create([
            'reference' => 'ALM-001',
            'name'      => 'Almacén Principal',
            'status'    => Warehouse::STATUS_OPEN,
            'location'  => 'Yumbo',
            'manager'   => 'Juan Perez',
            'capacity'  => 1000,
        ]);

        $this->assertSame('ALM-001', $w->reference());
        $this->assertSame('Almacén Principal', $w->name());
        $this->assertTrue($w->isActive());
        $this->assertSame('open', $w->status());
        $this->assertSame(1000, $w->capacity());
    }

    public function test_crear_falla_por_referencia_invalida(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Warehouse::create([
            'reference' => '!',
            'name'      => 'Ok',
            'capacity'  => 0,
        ]);
    }

    public function test_crear_falla_por_capacidad_negativa(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Warehouse::create([
            'reference' => 'ALM-002',
            'name'      => 'Ok',
            'capacity'  => -1,
        ]);
    }
}
