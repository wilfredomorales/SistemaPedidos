<?php

namespace Tests\Feature;

use App\Exports\InformeFinalExport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Tests\TestCase;

class OperationsReportsTest extends TestCase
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
            ->assertSee(route('reportes.informefinal'), false)
            ->assertSee('Generar informe');
    }

    public function test_final_analysis_link_is_available_from_standalone_operations_sidebar()
    {
        $this->get(route('reportes.controldec'))
            ->assertOk()
            ->assertSee('INFORME FINAL ANALISIS')
            ->assertSee(route('reportes.informefinal'), false);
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
            ->assertSee('Exportar tablas a Excel')
            ->assertSee('Se pasó del presupuesto')
            ->assertSee('table-danger')
            ->assertSee('Escoba')
            ->assertDontSee('Balde');
    }

    public function test_final_analysis_uses_the_material_price_saved_for_the_requested_month()
    {
        $this->createClosedOrder();
        $materialId = DB::table('materiales_adicionales')
            ->where('nombre', 'Escoba')
            ->value('id');
        DB::table('materiales_adicionales')->where('id', $materialId)->update(['monto' => 99]);
        DB::table('materiales_adicionales_montos')->insert([
            'material_adicional_id' => $materialId,
            'mes' => 'Enero',
            'anio' => 2026,
            'monto' => 12,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post(route('reportes.informefinalcargar'), [
            'mes' => 1,
            'año' => 2026,
        ])->assertOk()
            ->assertViewHas('resumen', function ($resumen) {
                return (float) $resumen->first()->adicional === 36.0;
            })
            ->assertViewHas('materialesAdicionales', function ($detalles) {
                $detalle = $detalles->first();

                return (float) $detalle->precio_unitario === 12.0
                    && (float) $detalle->costo_total === 36.0;
            });
    }

    public function test_client_report_uses_each_months_material_price_in_a_range()
    {
        $this->createClosedOrder();
        $materialId = DB::table('materiales_adicionales')
            ->where('nombre', 'Escoba')
            ->value('id');
        DB::table('materiales_adicionales')->where('id', $materialId)->update(['monto' => 99]);
        DB::table('materiales_adicionales_montos')->insert([
            [
                'material_adicional_id' => $materialId,
                'mes' => 'Enero',
                'anio' => 2026,
                'monto' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'material_adicional_id' => $materialId,
                'mes' => 'Febrero',
                'anio' => 2026,
                'monto' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        $pedidoId = DB::table('pedidomaterial')->insertGetId([
            'nombreSucursal' => 'Sucursal Demo',
            'mes' => 'Febrero',
            'fecha' => '2026-02-15',
            'supervisora_id' => DB::table('supervisoras')->value('id'),
            'estado' => 'CERRADO',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pedido_material_add')->insert([
            'pedido_material_id' => $pedidoId,
            'material_adicional_id' => $materialId,
            'cantidad' => 2,
            'unidad' => 'unidad',
            'observacion' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post(route('reportes.porclientescargar'), [
            'mes_inicio' => 1,
            'mes_fin' => 2,
            'año' => 2026,
            'cliente_nombre' => 'Sucursal Demo',
        ])->assertOk()
            ->assertViewHas('materiales_adicionales_organizados', function ($materiales) {
                $meses = $materiales['Escoba']['meses'];

                return (float) $meses['Enero']['costo'] === 10.0
                    && (float) $meses['Enero']['total'] === 30.0
                    && (float) $meses['Febrero']['costo'] === 20.0
                    && (float) $meses['Febrero']['total'] === 40.0;
            });
    }

    public function test_final_analysis_exports_all_result_tables_to_excel()
    {
        $this->createClosedOrder();
        DB::table('cliente')->where('nombre', 'Sucursal Demo')->update(['montoP' => 20]);
        Excel::fake();

        $this->post(route('reportes.informefinal.exportar'), [
            'mes' => 1,
            'año' => 2026,
        ])->assertOk();

        Excel::assertDownloaded('informe-final-analisis-1-2026.xlsx', function ($export) {
            if (!$export instanceof InformeFinalExport) {
                return false;
            }

            $sheets = $export->sheets();
            $styles = $sheets[0]->styles(new Worksheet(new Spreadsheet()));

            return count($sheets) === 3
                && $sheets[0]->title() === 'Resumen por contrato'
                && $sheets[0]->array()[0][0] === 'Sucursal Demo'
                && (float) $sheets[0]->array()[0][3] === 40.0
                && $sheets[0]->array()[0][5] === 'Se pasó del presupuesto'
                && $styles['F3']['fill']['startColor']['rgb'] === 'F8D7DA'
                && $styles['G3']['font']['color']['rgb'] === 'DC3545'
                && $sheets[1]->title() === 'Pedido de material'
                && $sheets[1]->array()[0][1] === 'Detergente'
                && $sheets[2]->title() === 'Material adicional'
                && $sheets[2]->array()[0][1] === 'Escoba';
        });
    }

    public function test_final_analysis_excel_applies_red_styles_to_over_budget_cells()
    {
        $export = new InformeFinalExport('Enero 2026', collect([
            (object) [
                'contrato' => 'Sucursal Excedida',
                'pedido' => 80,
                'adicional' => 40,
                'pedido_total' => 120,
                'presupuesto' => 100,
                'excedido' => true,
                'monto_diferencia' => -20,
            ],
            (object) [
                'contrato' => 'Sucursal Dentro',
                'pedido' => 60,
                'adicional' => 20,
                'pedido_total' => 80,
                'presupuesto' => 100,
                'excedido' => false,
                'monto_diferencia' => 20,
            ],
        ]), collect(), collect());
        $xlsx = Excel::raw($export, \Maatwebsite\Excel\Excel::XLSX);
        $temporaryFile = tempnam(sys_get_temp_dir(), 'informe-final-');

        try {
            file_put_contents($temporaryFile, $xlsx);
            $spreadsheet = IOFactory::createReader('Xlsx')->load($temporaryFile);
            $sheet = $spreadsheet->getSheetByName('Resumen por contrato');

            $this->assertSame('F8D7DA', $sheet->getStyle('F3')->getFill()->getStartColor()->getRGB());
            $this->assertSame('721C24', $sheet->getStyle('F3')->getFont()->getColor()->getRGB());
            $this->assertSame('DC3545', $sheet->getStyle('G3')->getFont()->getColor()->getRGB());
            $this->assertSame('none', $sheet->getStyle('F4')->getFill()->getFillType());
        } finally {
            unlink($temporaryFile);
        }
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
