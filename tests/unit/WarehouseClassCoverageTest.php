<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseClassCoverageTest extends TestCase
{
    public function testClaseWarehouseSeCargaCorrectamente(): void
    {
        // Esta simple invocación fuerza la carga y ejecución estática de la clase
        $this->assertTrue(class_exists(Warehouse::class), 'La clase Warehouse no se pudo cargar');
        $this->assertIsString(Warehouse::STATUS_OPEN);
        $this->assertIsString(Warehouse::STATUS_CLOSED);
    }
}
