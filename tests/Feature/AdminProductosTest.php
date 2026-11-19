<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductosTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_register_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.productos.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.productos.store'), [
                'nombre' => 'Audífonos',
                'precio' => 199.50,
                'descripcion' => 'Audífonos inalámbricos.',
            ])
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Audífonos',
            'precio' => 199.50,
            'descripcion' => 'Audífonos inalámbricos.',
            'estado' => 'Disponible',
        ]);
    }

    public function test_invalid_product_data_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.productos.create'))
            ->post(route('admin.productos.store'), [
                'nombre' => '',
                'precio' => -1,
                'descripcion' => '',
            ])
            ->assertRedirect(route('admin.productos.create'))
            ->assertSessionHasErrors(['nombre', 'precio', 'descripcion']);

        $this->assertDatabaseCount('productos', 0);
    }

    public function test_a_client_cannot_access_admin_products(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);

        $this->actingAs($cliente)
            ->get(route('admin.productos.index'))
            ->assertForbidden();
    }

    public function test_admin_products_page_lists_saved_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Producto::factory()->create(['nombre' => 'Producto guardado']);

        $this->actingAs($admin)
            ->get(route('admin.productos.index'))
            ->assertOk()
            ->assertSee('Producto guardado');
    }
}
