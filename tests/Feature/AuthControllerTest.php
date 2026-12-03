<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_client_with_a_hashed_password(): void
    {
        $this->post(route('register.post'), [
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.test',
            'password' => 'password-segura',
            'password_confirmation' => 'password-segura',
        ])->assertRedirect(route('dashboard'));

        $cliente = User::where('email', 'cliente@example.test')->firstOrFail();

        $this->assertSame('cliente', $cliente->role);
        $this->assertTrue(Hash::check('password-segura', $cliente->password));
    }

    public function test_registration_rejects_non_string_and_oversized_passwords(): void
    {
        foreach ([
            ['password' => ['password-segura'], 'password_confirmation' => ['password-segura']],
            ['password' => str_repeat('a', 256), 'password_confirmation' => str_repeat('a', 256)],
        ] as $passwordData) {
            $this->from(route('register'))
                ->post(route('register.post'), [
                    'name' => 'Cliente de prueba',
                    'email' => fake()->unique()->safeEmail(),
                    ...$passwordData,
                ])
                ->assertRedirect(route('register'))
                ->assertSessionHasErrors('password');
        }
    }

    public function test_login_rejects_non_string_passwords(): void
    {
        $this->from(route('login'))
            ->post(route('login.post'), [
                'email' => 'cliente@example.test',
                'password' => ['no-es-una-cadena'],
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('password');

    }
}
