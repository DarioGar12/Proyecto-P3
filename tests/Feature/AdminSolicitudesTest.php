<?php

namespace Tests\Feature;

use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSolicitudesTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_review_and_update_client_requests(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cliente = User::factory()->create(['role' => 'cliente']);
        $descripcion = str_repeat('Detalle completo de la solicitud. ', 6);
        $solicitud = Solicitud::factory()->for($cliente)->create([
            'asunto' => 'Consulta pendiente',
            'descripcion' => $descripcion,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.solicitudes.index'))
            ->assertOk()
            ->assertSee($cliente->name)
            ->assertSee($cliente->email)
            ->assertSee('Consulta pendiente')
            ->assertSee($descripcion);

        $this->actingAs($admin)
            ->patch(route('admin.solicitudes.update', $solicitud), [
                'estado' => 'en_proceso',
            ])
            ->assertRedirect(route('admin.solicitudes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud->id,
            'estado' => 'en_proceso',
        ]);

        $this->actingAs($cliente)
            ->get(route('cliente.solicitudes.index'))
            ->assertOk()
            ->assertSee('En proceso');
    }

    public function test_an_admin_cannot_set_an_unsupported_request_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $solicitud = Solicitud::factory()->create(['estado' => 'pendiente']);
        Solicitud::factory()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.solicitudes.index'))
            ->followingRedirects()
            ->patch(route('admin.solicitudes.update', $solicitud), [
                'estado' => 'cerrada',
            ]);

        $response->assertOk();

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud->id,
            'estado' => 'pendiente',
        ]);

        $response->assertSeeText('estado');
        $this->assertSame(1, substr_count($response->getContent(), '<p class="error">'));
    }

    public function test_a_client_cannot_access_admin_request_management(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);
        $solicitud = Solicitud::factory()->for($cliente)->create();

        $this->actingAs($cliente)
            ->get(route('admin.solicitudes.index'))
            ->assertForbidden();

        $this->actingAs($cliente)
            ->patch(route('admin.solicitudes.update', $solicitud), [
                'estado' => 'resuelta',
            ])
            ->assertForbidden();
    }
}
