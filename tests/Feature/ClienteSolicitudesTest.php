<?php

namespace Tests\Feature;

use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteSolicitudesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_client_can_submit_a_request_that_is_saved_for_them(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)
            ->get(route('cliente.solicitudes.create'))
            ->assertOk();

        $this->actingAs($cliente)
            ->post(route('cliente.solicitudes.store'), [
                'asunto' => 'Consulta de servicio',
                'descripcion' => 'Necesito información sobre el servicio.',
            ])
            ->assertRedirect(route('cliente.solicitudes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('solicitudes', [
            'user_id' => $cliente->id,
            'asunto' => 'Consulta de servicio',
            'descripcion' => 'Necesito información sobre el servicio.',
            'estado' => 'pendiente',
        ]);
    }

    public function test_a_client_only_sees_their_own_requests(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);
        $otroCliente = User::factory()->create(['role' => 'cliente']);

        Solicitud::factory()->for($cliente)->create([
            'asunto' => 'Solicitud propia',
        ]);
        Solicitud::factory()->for($otroCliente)->create([
            'asunto' => 'Solicitud privada de otra persona',
        ]);

        $this->actingAs($cliente)
            ->get(route('cliente.solicitudes.index'))
            ->assertOk()
            ->assertSee('Cliente')
            ->assertSee('Cerrar sesión')
            ->assertSee('Solicitud propia')
            ->assertDontSee('Solicitud privada de otra persona');
    }

    public function test_invalid_request_data_is_rejected(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)
            ->from(route('cliente.solicitudes.create'))
            ->post(route('cliente.solicitudes.store'), [
                'asunto' => '',
                'descripcion' => '',
            ])
            ->assertRedirect(route('cliente.solicitudes.create'))
            ->assertSessionHasErrors(['asunto', 'descripcion']);

        $this->assertDatabaseCount('solicitudes', 0);
    }
}
