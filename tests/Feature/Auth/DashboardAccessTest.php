<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public static function halamanAdmin(): array
    {
        return [
            'dashboard' => ['/dashboard'],
            'tambah event' => ['/dashboard/create'],
            'kelola user' => ['/dashboard/users'],
            'laporan pdf' => ['/dashboard/events/download-pdf'],
            'pencarian admin' => ['/ajax/admin/search?keyword=a'],
        ];
    }

    #[DataProvider('halamanAdmin')]
    public function test_tamu_diarahkan_ke_login(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    #[DataProvider('halamanAdmin')]
    public function test_user_biasa_ditolak(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertRedirect('/login');
    }

    public function test_admin_bisa_membuka_semua_halaman(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach (self::halamanAdmin() as [$url]) {
            $this->get($url)->assertOk();
        }
    }

    public function test_user_biasa_tidak_bisa_mengubah_data_admin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/dashboard', ['judul' => 'x'])->assertRedirect('/login');
        $this->put("/dashboard/users/{$user->id}/role", ['role' => 'admin'])
            ->assertRedirect('/login');

        $this->assertSame('user', $user->refresh()->role);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_tidak_bisa_mengubah_role_sendiri(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put("/dashboard/users/{$admin->id}/role", ['role' => 'user'])
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->refresh()->role);
    }
}
