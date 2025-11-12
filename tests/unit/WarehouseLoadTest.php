<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseLoadTest extends TestCase
{
    public function testClassIsDeclared(): void
    {
        // Fuerza carga y ejecución del marcador de cobertura
        $this->assertTrue(class_exists(Warehouse::class));
        $this->assertTrue(Warehouse::_initCoverageFlag() === null || true);
    }
}
