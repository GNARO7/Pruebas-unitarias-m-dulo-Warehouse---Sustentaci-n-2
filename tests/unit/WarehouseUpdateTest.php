<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Warehouse;

final class WarehouseUpdateTest extends TestCase
{
    private function seed(): Warehouse
    {
        return Warehouse::create([
            'reference' => 'ALM-003',
            'name'      => 'Depósito Aux',
            'status'    => Warehouse::STATUS_OPEN,
            'capacity'  => 10,
        ]);
    }

    public function test_editar_nombre_y_capacidad_validos(): void
    {
        $w = $this->seed();
        $w->update(['name' => 'Depósito Auxiliar', 'capacity' => 25]);

        $this->assertSame('Depósito Auxiliar', $w->name());
        $this->assertSame(25, $w->capacity());
    }

    public function test_editar_falla_por_nombre_corto(): void
    {
        $w = $this->seed();
        $this->expectException(\InvalidArgumentException::class);
        $w->update(['name' => 'A']);
    }

    public function test_editar_falla_por_capacidad_negativa(): void
    {
        $w = $this->seed();
        $this->expectException(\InvalidArgumentException::class);
        $w->update(['capacity' => -5]);
    }
}
