<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginLogoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function login(User $user, string $password = 'password')
    {
        return $this->from('/login')->post('/login', [
            'email' => $user->email, 'password' => $password,
        ]);
    }

    public function test_form_login_tampil(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_user_diarahkan_ke_beranda(): void
    {
        $user = User::factory()->create();

        $this->login($user)->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_diarahkan_ke_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->login($admin)->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_password_salah_ditolak(): void
    {
        $this->login(User::factory()->create(), 'salah123')
            ->assertRedirect('/login')
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_kosong_ditolak(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi_login(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }
}
