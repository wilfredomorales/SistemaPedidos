<?php

namespace Tests\Feature;

use App\Imports\MaterialesImport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MaterialAdicionalPricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'OPERACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs(User::factory()->create([
            'role_id' => $roleId,
            'id_userp' => 0,
        ]));
    }

    public function test_manual_edit_saves_the_price_for_the_selected_month_without_changing_the_current_price()
    {
        $now = now();
        $materialId = DB::table('materiales_adicionales')->insertGetId([
            'codigo' => 'ESC-01',
            'nombre' => 'Escoba',
            'unidad' => 'unidad',
            'monto' => 50,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->put(route('materiales.update', $materialId), [
            'nombre' => 'Escoba',
            'unidad' => 'unidad',
            'monto' => 12.5,
            'mes' => 1,
            'anio' => 2025,
        ])->assertRedirect(route('materiales.index'));

        $this->assertDatabaseHas('materiales_adicionales', [
            'id' => $materialId,
            'monto' => 50,
        ]);
        $this->assertDatabaseHas('materiales_adicionales_montos', [
            'material_adicional_id' => $materialId,
            'mes' => 'Enero',
            'anio' => 2025,
            'monto' => 12.5,
        ]);
    }

    public function test_bulk_import_upserts_monthly_prices_and_preserves_current_price_for_past_months()
    {
        $now = now();
        $materialId = DB::table('materiales_adicionales')->insertGetId([
            'codigo' => 'ESC-01',
            'nombre' => 'Escoba',
            'unidad' => 'unidad',
            'monto' => 50,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $import = new MaterialesImport('Enero', 2025, false);

        $import->model([
            'codigo' => 'ESC-01',
            'articulo' => 'Escoba actualizada',
            'unidad' => 'unidad',
            'costo' => 12.5,
        ]);
        $import->model([
            'codigo' => 'ESC-01',
            'articulo' => 'Escoba actualizada',
            'unidad' => 'unidad',
            'costo' => 13.25,
        ]);

        $this->assertDatabaseHas('materiales_adicionales', [
            'id' => $materialId,
            'monto' => 50,
        ]);
        $this->assertDatabaseHas('materiales_adicionales_montos', [
            'material_adicional_id' => $materialId,
            'mes' => 'Enero',
            'anio' => 2025,
            'monto' => 13.25,
        ]);
        $this->assertSame(
            1,
            DB::table('materiales_adicionales_montos')
                ->where('material_adicional_id', $materialId)
                ->where('mes', 'Enero')
                ->where('anio', 2025)
                ->count()
        );
    }
}
