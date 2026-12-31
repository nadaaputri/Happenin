<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function dataDaftar(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso', 'email' => 'budi@contoh.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ], $ubah);
    }

    public function test_form_daftar_tampil(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_daftar_berhasil_dan_langsung_login(): void
    {
        $this->post('/register', $this->dataDaftar())->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'budi@contoh.com', 'role' => 'user']);
    }

    public function test_daftar_tidak_bisa_membuat_akun_admin(): void
    {
        $this->post('/register', $this->dataDaftar(['role' => 'admin']));

        $this->assertDatabaseHas('users', ['email' => 'budi@contoh.com', 'role' => 'user']);
        $this->assertDatabaseMissing('users', ['role' => 'admin']);
    }

    public static function dataSalah(): array
    {
        return [
            'nama berisi angka' => [['nama' => 'Budi123'], 'nama'],
            'email sudah ada' => [['email' => 'ada@contoh.com'], 'email'],
            'password pendek' => [['password' => '123', 'password_confirmation' => '123'], 'password'],
            'konfirmasi beda' => [['password_confirmation' => 'lain1234'], 'password'],
        ];
    }

    #[DataProvider('dataSalah')]
    public function test_daftar_dengan_data_salah_ditolak(array $ubah, string $field): void
    {
        User::factory()->create(['email' => 'ada@contoh.com']);

        $this->post('/register', $this->dataDaftar($ubah))->assertSessionHasErrors($field);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }
}
