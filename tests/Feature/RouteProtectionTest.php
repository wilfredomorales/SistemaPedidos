<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RouteProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_pages_stay_public()
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_guests_are_redirected_to_login()
    {
        $this->get('/operaciones')->assertRedirect('/login');
        $this->get('/supervisor')->assertRedirect('/login');
        $this->get('/almacen')->assertRedirect('/login');
        $this->get('/calidad')->assertRedirect('/login');
        $this->get('/supervisora/pedidos')->assertRedirect('/login');
        $this->get('/operaciones/clientes')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
        $this->post(route('reportes.controldeccargar'), [])->assertRedirect('/login');
        $this->getJson('/api/pedidos/medidores?mes=1&anio=2026')->assertUnauthorized();
    }

    public function test_users_cannot_open_another_roles_pages()
    {
        $this->actingAs($this->makeUser('OPERACIONES'));
        $this->get('/supervisor')->assertForbidden();
        $this->get('/almacen')->assertForbidden();

        $this->actingAs($this->makeUser('SUPERVISORA'));
        $this->get('/operaciones')->assertForbidden();
        $this->get('/operaciones/clientes')->assertForbidden();
    }

    public function test_closing_or_reassigning_an_order_requires_post()
    {
        $this->actingAs($this->makeUser('OPERACIONES'));

        $this->get('/operaciones/pedidos/cerrar/1')->assertStatus(405);
        $this->get('/operaciones/pedidos/reasignar/1')->assertStatus(405);
    }

    public function test_supervisora_cannot_open_another_supervisora_order()
    {
        $now = now();
        DB::table('supervisoras')->insert([
            'nombre' => 'Supervisora Propia',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $otherId = DB::table('supervisoras')->insertGetId([
            'nombre' => 'Supervisora Ajena',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $pedidoId = DB::table('pedidomaterial')->insertGetId([
            'nombreSucursal' => 'Sucursal Ajena',
            'supervisora_id' => $otherId,
            'estado' => 'ASIGNADO',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($this->makeUser('SUPERVISORA', 1));

        $this->get("/supervisora/pedidos/{$pedidoId}/ver")->assertForbidden();
        $this->get("/supervisora/pedidos/{$pedidoId}/edit")->assertForbidden();
        $this->get("/pedido/{$pedidoId}/descargar-pdf")->assertForbidden();
    }

    private function makeUser(string $role, int $idUserp = 0): User
    {
        $roleId = DB::table('roles')->insertGetId([
            'name' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return User::factory()->create([
            'role_id' => $roleId,
            'id_userp' => $idUserp,
        ]);
    }
}
