<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/rooms')->assertRedirect(route('login'));
        $this->get('/rooms/trash')->assertRedirect(route('login'));
        $this->get('/tenants')->assertRedirect(route('login'));
    }

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Selamat datang kembali.');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Mulai kelola rumah singgahmu.');
    }

    public function test_user_can_register_with_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Tara Dewi',
            'email' => 'tara@rumahsinggah.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'tara@rumahsinggah.id')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@rumahsinggah.id',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@rumahsinggah.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'admin@rumahsinggah.id',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
