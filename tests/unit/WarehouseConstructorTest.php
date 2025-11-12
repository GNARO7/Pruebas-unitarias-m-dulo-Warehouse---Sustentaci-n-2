<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;
use ReflectionClass;

final class WarehouseConstructorTest extends TestCase
{
    public function testConstructorCreaInstanciaValida(): void
    {
        $reflection = new ReflectionClass(Warehouse::class);
        $constructor = $reflection->getConstructor();

        // Permitir acceso a constructor privado
        $constructor->setAccessible(true);

        // Crear instancia de Warehouse manualmente
        $warehouse = $reflection->newInstanceWithoutConstructor();
        $constructor->invoke(
            $warehouse,
            'ALM001',          // reference
            'Central',         // name
            Warehouse::STATUS_OPEN,
            'Zona B',          // location
            'Marvin',          // manager
            80                 // capacity
        );

        $this->assertInstanceOf(Warehouse::class, $warehouse, 'No se creó instancia de Warehouse');
        $this->assertTrue($warehouse->isActive(), 'El almacén debería estar activo tras construirse');
        $this->assertSame('ALM001', $warehouse->reference());
        $this->assertSame('Central', $warehouse->name());
        $this->assertSame(Warehouse::STATUS_OPEN, $warehouse->status());
        $this->assertSame('Zona B', $warehouse->location());
        $this->assertSame('Marvin', $warehouse->manager());
        $this->assertSame(80, $warehouse->capacity());
    }
}
