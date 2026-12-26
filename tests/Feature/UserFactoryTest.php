<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_creates_user_successfully(): void
    {
        $user = User::factory()->create();

        $this->assertNotEmpty($user->nama);
        $this->assertSame('user', $user->role);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nama' => $user->nama,
            'email' => $user->email,
            'role' => 'user',
        ]);
    }
}
