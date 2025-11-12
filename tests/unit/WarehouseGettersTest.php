<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseGettersTest extends TestCase
{
    public function testGettersRetornanValoresEsperados(): void
    {
        $warehouse = Warehouse::create([
            'reference' => 'ALM123',
            'name'      => 'Principal',
            'status'    => Warehouse::STATUS_CLOSED,
            'location'  => 'Zona A',
            'manager'   => 'Genaro Vegas',
            'capacity'  => 120,
        ]);

        $this->assertSame('ALM123', $warehouse->reference(), 'Referencia incorrecta');
        $this->assertSame('Principal', $warehouse->name(), 'Nombre incorrecto');
        $this->assertSame(Warehouse::STATUS_CLOSED, $warehouse->status(), 'Estado incorrecto');
        $this->assertSame(120, $warehouse->capacity(), 'Capacidad incorrecta');
        $this->assertSame('Zona A', $warehouse->location(), 'Ubicación incorrecta');
        $this->assertSame('Genaro Vegas', $warehouse->manager(), 'Responsable incorrecto');
        $this->assertTrue($warehouse->isActive(), 'El almacén debería estar activo al crearse');
    }
}
