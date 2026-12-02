<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OperationsDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_operations_dashboard_has_month_filter_tasks_and_read_only_calendar_controls()
    {
        $this->actingAsOperaciones();

        $this->get('/operaciones')
            ->assertOk()
            ->assertSee('dashboard-month')
            ->assertSee('calendar-previous')
            ->assertSee('calendar-next')
            ->assertSee('calendar-today')
            ->assertSee('Mis tareas')
            ->assertSee('Ver pedidos del mes');
    }

    public function test_operations_menu_shows_the_signed_in_user_with_a_default_person_icon()
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'OPERACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = $this->createUser($roleId);
        $user->name = 'María González';
        $user->save();

        $this->actingAs($user)
            ->get('/operaciones')
            ->assertOk()
            ->assertSee('María González')
            ->assertSee('fa-user')
            ->assertSee('Cerrar sesión')
            ->assertDontSee('NOMBRE DE USUARIO')
            ->assertDontSee('user2-160x160.jpg');
    }

    public function test_legacy_operations_report_uses_the_shared_layout()
    {
        $html = view('operaciones.controldec', [
            'periodo' => null,
            'meses' => [],
            'mesInicio' => 1,
            'mesFin' => 1,
            'anio' => 2026,
            'pedidos' => collect(),
            'errors' => new \Illuminate\Support\MessageBag(),
        ])->render();

        $this->assertStringContainsString('operaciones-layout', $html);
        $this->assertStringContainsString('operaciones.css', $html);
        $this->assertStringContainsString('Control de Compensaciones', $html);
        $this->assertStringContainsString('dataTables.bootstrap4.min.js', $html);
    }

    public function test_supervisor_home_shows_the_user_and_current_month_calendar()
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'SUPERVISORA',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = User::factory()->create([
            'name' => 'Lucía Supervisora',
            'role_id' => $roleId,
            'id_userp' => 0,
        ]);

        $this->actingAs($user)
            ->get('/supervisor')
            ->assertOk()
            ->assertSee('Lucía Supervisora')
            ->assertSee('Calendario')
            ->assertSee(\Carbon\Carbon::today()->toDateString())
            ->assertSee(route('supervisora.pedidos.index'), false)
            ->assertSee(route('supervisora.reportepedidos'), false)
            ->assertDontSee('New Orders')
            ->assertDontSee('To Do List');
    }

    public function test_supervisor_orders_view_uses_the_shared_layout_and_responsive_tables()
    {
        $html = view('supervisora.suppedidomaterial', [
            'pedidosAsig' => collect(),
            'pedidosConf' => collect(),
            'pedidosObse' => collect(),
        ])->render();

        $this->assertStringContainsString('operaciones-layout', $html);
        $this->assertStringContainsString('operaciones.css', $html);
        $this->assertStringContainsString('Pedidos Asignados', $html);
        $this->assertStringContainsString('dataTables.bootstrap4.min.js', $html);
        $this->assertSame(3, substr_count($html, 'table-responsive supervisora-table-wrap'));
    }

    public function test_dashboard_metrics_only_count_orders_for_selected_month_and_year()
    {
        $this->actingAsOperaciones();

        $this->insertOrder('NUEVO', '2026-01-03');
        $this->insertOrder('NUEVO', '2026-01-20');
        $this->insertOrder('ASIGNADO', '2026-01-08');
        $this->insertOrder('OBSERVADO', '2026-01-12');
        $this->insertOrder('CERRADO', '2026-01-29');
        $this->insertOrder('ASIGNADO', '2026-02-01');
        $this->insertOrder('NUEVO', '2025-01-15');

        $this->getJson('/api/pedidos/medidores?mes=1&anio=2026')
            ->assertOk()
            ->assertExactJson([
                'mes' => 1,
                'anio' => 2026,
                'nuevos' => 2,
                'asignados' => 1,
                'observados' => 1,
                'cerrados' => 1,
            ]);
    }

    public function test_dashboard_metrics_validate_the_selected_month()
    {
        $this->actingAsOperaciones();

        $this->getJson('/api/pedidos/medidores?mes=13&anio=2026')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('mes');
    }

    public function test_tasks_are_authenticated_and_can_be_created_updated_and_deleted()
    {
        $this->getJson('/api/tasks')->assertUnauthorized();

        $roleId = DB::table('roles')->insertGetId([
            'name' => 'OPERACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user = $this->createUser($roleId);
        $this->actingAs($user);

        $createResponse = $this->postJson('/api/tasks', [
            'descripcion' => 'Revisar pedidos',
            'completed' => false,
        ])->assertCreated()
            ->assertJsonPath('descripcion', 'Revisar pedidos');
        $taskId = $createResponse->json('id');

        $this->putJson('/api/tasks/' . $taskId, ['completed' => true])
            ->assertOk()
            ->assertJsonPath('completed', true);

        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.descripcion', 'Revisar pedidos');

        $this->deleteJson('/api/tasks/' . $taskId)
            ->assertOk();

        $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
    }

    public function test_users_cannot_update_or_delete_another_users_task()
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'OPERACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $owner = $this->createUser($roleId);
        $otherUser = $this->createUser($roleId);
        $task = Task::create([
            'descripcion' => 'Tarea privada',
            'completed' => false,
            'user_id' => $owner->id,
        ]);

        $this->actingAs($otherUser)
            ->putJson('/api/tasks/' . $task->id, ['completed' => true])
            ->assertNotFound();

        $this->deleteJson('/api/tasks/' . $task->id)
            ->assertNotFound();
    }

    private function actingAsOperaciones(): void
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'OPERACIONES',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs($this->createUser($roleId));
    }

    private function insertOrder(string $status, string $date): void
    {
        DB::table('pedidomaterial')->insert([
            'mes' => date('F', strtotime($date)),
            'fecha' => $date,
            'estado' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createUser(int $roleId): User
    {
        return User::factory()->create([
            'role_id' => $roleId,
            'id_userp' => 0,
        ]);
    }
}
