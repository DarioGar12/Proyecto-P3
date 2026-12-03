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
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('Administrador')
            ->assertSee('Cerrar sesión');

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

    public function test_product_price_must_fit_the_database_precision_and_scale(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['100000000.00', '1.999'] as $precio) {
            $this->actingAs($admin)
                ->from(route('admin.productos.create'))
                ->post(route('admin.productos.store'), [
                    'nombre' => 'Producto de prueba',
                    'precio' => $precio,
                    'descripcion' => 'Descripción de prueba.',
                ])
                ->assertRedirect(route('admin.productos.create'))
                ->assertSessionHasErrors('precio');
        }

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

    public function test_an_admin_can_update_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $producto = Producto::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.productos.edit', $producto))
            ->assertOk()
            ->assertSee($producto->nombre);

        $this->actingAs($admin)
            ->put(route('admin.productos.update', $producto), [
                'nombre' => 'Producto actualizado',
                'precio' => 275.50,
                'descripcion' => 'Descripción actualizada.',
                'estado' => 'Agotado',
            ])
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Producto actualizado',
            'precio' => 275.50,
            'descripcion' => 'Descripción actualizada.',
            'estado' => 'Agotado',
        ]);
    }

    public function test_invalid_product_updates_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $producto = Producto::factory()->create(['nombre' => 'Producto original']);

        $this->actingAs($admin)
            ->from(route('admin.productos.edit', $producto))
            ->put(route('admin.productos.update', $producto), [
                'nombre' => '',
                'precio' => -1,
                'descripcion' => '',
                'estado' => 'No disponible',
            ])
            ->assertRedirect(route('admin.productos.edit', $producto))
            ->assertSessionHasErrors(['nombre', 'precio', 'descripcion', 'estado']);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Producto original',
        ]);
    }

    public function test_an_admin_can_delete_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $producto = Producto::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.productos.destroy', $producto))
            ->assertRedirect(route('admin.productos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_a_client_cannot_delete_a_product(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);
        $producto = Producto::factory()->create();

        $this->actingAs($cliente)
            ->delete(route('admin.productos.destroy', $producto))
            ->assertForbidden();

        $this->assertDatabaseHas('productos', ['id' => $producto->id]);
    }
}
