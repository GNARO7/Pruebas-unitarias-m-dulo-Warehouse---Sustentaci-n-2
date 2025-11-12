<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseDeactivateTest extends TestCase
{
    public function test_desactivar_exitoso_si_status_closed(): void
    {
        $w = Warehouse::create([
            'reference' => 'ALM-004',
            'name'      => 'Temporal',
            'status'    => Warehouse::STATUS_CLOSED,
            'capacity'  => 0,
        ]);

        $w->deactivate();
        $this->assertFalse($w->isActive());
    }

    public function test_desactivar_falla_si_status_open(): void
    {
        $w = Warehouse::create([
            'reference' => 'ALM-005',
            'name'      => 'Principal',
            'status'    => Warehouse::STATUS_OPEN,
            'capacity'  => 100,
        ]);

        $this->expectException(\RuntimeException::class);
        $w->deactivate();
    }
}
