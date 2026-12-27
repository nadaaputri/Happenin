<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_superadmin_ditolak_dan_role_tidak_berubah(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->from(route('dashboard.users.index'))
            ->put(route('dashboard.users.update-role', $user->id), ['role' => 'superadmin'])
            ->assertRedirect(route('dashboard.users.index'))
            ->assertSessionHasErrors('role');

        $this->assertSame('user', $user->refresh()->role);
    }

    public function test_role_valid_berhasil_disimpan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->from(route('dashboard.users.index'))
            ->put(route('dashboard.users.update-role', $user->id), ['role' => 'admin'])
            ->assertRedirect(route('dashboard.users.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame('admin', $user->refresh()->role);

        $this->actingAs($admin)
            ->from(route('dashboard.users.index'))
            ->put(route('dashboard.users.update-role', $user->id), ['role' => 'user'])
            ->assertRedirect(route('dashboard.users.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame('user', $user->refresh()->role);
    }
}
