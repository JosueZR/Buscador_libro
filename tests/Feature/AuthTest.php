<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function register_page_is_accessible(): void
    {
        $response = $this->withoutVite()->get(route('auth.register'));
        $response->assertStatus(200);
        $response->assertSee('Crear cuenta');
    }

    /** @test */
    public function user_can_register_with_valid_data(): void
    {
        $response = $this->withoutVite()->post(route('auth.register'), [
            'name'                  => 'Ana García',
            'email'                 => 'ana@test.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['email' => 'ana@test.com']);
    }

    /** @test */
    public function user_can_login_with_correct_credentials(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['password' => bcrypt('secret123')]);

        $response = $this->post(route('auth.login.post'), [
            'email'    => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function login_fails_with_wrong_password(): void
    {
        $this->withoutVite();
        $user = User::factory()->create(['password' => bcrypt('correct')]);

        $response = $this->post(route('auth.login.post'), [
            'email'    => $user->email,
            'password' => 'wrong',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
