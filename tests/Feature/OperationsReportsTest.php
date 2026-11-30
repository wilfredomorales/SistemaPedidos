<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OperationsReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_control_compensaciones_calculates_requested_cost_and_budget_difference()
    {
        $this->createClosedOrder();

        $response = $this->post(route('reportes.controldeccargar'), [
            'mes_inicio' => 1,
            'mes_fin' => 1,
            'año' => 2026,
        ]);

        $response->assertOk()
            ->assertViewHas('periodo', 'Enero - Enero 2026')
            ->assertViewHas('pedidos', function ($pedidos) {
                return $pedidos->count() === 1
                    && (int) $pedidos->first()->montoP === 100
                    && (float) $pedidos->first()->total_insumos === 10.0;
            })
            ->assertSee('AHORRO');
    }

    public function test_pedido_material_report_returns_original_and_supervisora_request_details()
    {
        $this->createClosedOrder();

        $response = $this->post(route('reportes.pedidodemcargar'), [
            'mes_inicio' => 1,
            'mes_fin' => 1,
            'año' => 2026,
        ]);

        $response->assertOk()
            ->assertViewHas('pedidos', function ($pedidos) {
                $pedido = $pedidos->first();

                return $pedidos->count() === 1
                    && $pedido->articulo === 'Detergente'
                    && $pedido->supervisora === 'Supervisora Demo'
                    && $pedido->pedidoextra === '2'
                    && $pedido->observacion === 'Ajuste';
            })
            ->assertSee('Detergente')
            ->assertDontSee('..');
    }

    public function test_material_adicional_report_includes_materials_and_utensils_without_losing_rows()
    {
        $this->createClosedOrder();

        $response = $this->post(route('reportes.materialadicargar'), [
            'mes_inicio' => 1,
            'mes_fin' => 1,
            'año' => 2026,
        ]);

        $response->assertOk()
            ->assertViewHas('pedidos', function ($pedidos) {
                return $pedidos->count() === 2
                    && $pedidos->contains('nombreMaterial', 'Escoba')
                    && $pedidos->contains('nombreUtensilio', 'Balde');
            })
            ->assertSee('Escoba')
            ->assertSee('Balde');
    }

    public function test_reports_reject_a_month_range_that_runs_backwards()
    {
        $response = $this->from(route('reportes.controldec'))
            ->post(route('reportes.controldeccargar'), [
                'mes_inicio' => 10,
                'mes_fin' => 2,
                'año' => 2026,
            ]);

        $response->assertRedirect(route('reportes.controldec'))
            ->assertSessionHasErrors('mes_fin');
    }

    public function test_final_analysis_page_can_be_opened()
    {
        $this->get(route('reportes.informefinal'))
            ->assertOk()
            ->assertSee('Informe final análisis')
            ->assertSee('Generar informe');
    }

    public function test_final_analysis_summarizes_costs_and_includes_clients_without_activity()
    {
        $this->createClosedOrder();
        DB::table('cliente')->where('nombre', 'Sucursal Demo')->update(['montoP' => 20]);
        DB::table('cliente')->insert([
            'nombre' => 'Sucursal Sin Movimiento',
            'montoP' => 75,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post(route('reportes.informefinalcargar'), [
            'mes' => 1,
            'año' => 2026,
        ]);

        $response->assertOk()
            ->assertViewHas('periodo', 'Enero 2026')
            ->assertViewHas('resumen', function ($resumen) {
                $activo = $resumen->firstWhere('contrato', 'Sucursal Demo');
                $sinMovimiento = $resumen->firstWhere('contrato', 'Sucursal Sin Movimiento');

                return $resumen->count() === 2
                    && $activo !== null
                    && (float) $activo->pedido === 10.0
                    && (float) $activo->adicional === 30.0
                    && (float) $activo->pedido_total === 40.0
                    && (float) $activo->presupuesto === 20.0
                    && (float) $activo->monto_diferencia === -20.0
                    && (int) $activo->excedido === 1
                    && $sinMovimiento !== null
                    && (float) $sinMovimiento->pedido_total === 0.0
                    && (float) $sinMovimiento->monto_diferencia === 75.0;
            })
            ->assertViewHas('pedidoMaterial', function ($detalles) {
                $detalle = $detalles->first();

                return $detalles->count() === 1
                    && $detalle->producto === 'Detergente'
                    && (float) $detalle->precio_unitario === 5.0
                    && (float) $detalle->costo_total === 10.0;
            })
            ->assertViewHas('materialesAdicionales', function ($detalles) {
                $detalle = $detalles->first();

                return $detalles->count() === 1
                    && $detalle->producto === 'Escoba'
                    && (float) $detalle->precio_unitario === 10.0
                    && (float) $detalle->costo_total === 30.0;
            })
            ->assertSee('Se pasó del presupuesto')
            ->assertSee('table-danger')
            ->assertSee('Escoba')
            ->assertDontSee('Balde');
    }

    private function createClosedOrder(): void
    {
        $now = now();
        $supervisoraId = DB::table('supervisoras')->insertGetId([
            'nombre' => 'Supervisora Demo',
            'direccion' => null,
            'telefono' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('cliente')->insert([
            'nombre' => 'Sucursal Demo',
            'montoP' => 100,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $pedidoId = DB::table('pedidomaterial')->insertGetId([
            'nombreSucursal' => 'Sucursal Demo',
            'mes' => 'Enero',
            'fecha' => '2026-01-15',
            'supervisora_id' => $supervisoraId,
            'estado' => 'CERRADO',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('insumo')->insert([
            'nombre' => 'Detergente',
            'unidad' => 'unidad',
            'monto' => 5,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('insumos')->insert([
            'articulo' => 'Detergente',
            'cantidad' => '4',
            'pedido' => (string) $pedidoId,
            'pedidoextra' => '2',
            'observacion' => 'Ajuste',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $materialId = DB::table('materiales_adicionales')->insertGetId([
            'nombre' => 'Escoba',
            'unidad' => 'unidad',
            'monto' => 10,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('pedido_material_add')->insert([
            'pedido_material_id' => $pedidoId,
            'material_adicional_id' => $materialId,
            'cantidad' => 3,
            'unidad' => 'unidad',
            'observacion' => 'Material observado',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $utensilioId = DB::table('utensilios')->insertGetId([
            'nombre' => 'Balde',
            'unidad' => 'unidad',
            'monto' => 20,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('pedido_utensilio_add')->insert([
            'pedido_material_id' => $pedidoId,
            'utensilio_id' => $utensilioId,
            'cantidad' => 1,
            'unidad' => 'unidad',
            'observacion' => 'Utensilio observado',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
