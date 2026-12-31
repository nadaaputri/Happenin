<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

abstract class AdminEventTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Category $category;

    private string $publicDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        // Upload dan hapus gambar tidak boleh menyentuh public/img asli.
        $this->publicDir = sys_get_temp_dir().'/happenin-'.uniqid();
        File::makeDirectory($this->publicDir.'/img', 0755, true);
        $this->app->usePublicPath($this->publicDir);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->category = Category::create([
            'nama' => 'Musik', 'slug' => 'musik', 'ikon' => 'music', 'warna' => 'blue',
        ]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicDir);
        parent::tearDown();
    }

    protected function dataEvent(array $ubah = []): array
    {
        return array_merge([
            'judul' => 'Konser Bandung', 'deskripsi' => 'Deskripsi event',
            'tanggal_event' => '2027-01-15', 'lokasi' => 'Bandung',
            'category_id' => $this->category->id,
        ], $ubah);
    }

    protected function buatEvent(?string $gambar = null): Event
    {
        if ($gambar) {
            File::put(public_path('img/'.$gambar), 'isi');
        }

        return Event::create($this->dataEvent([
            'user_id' => $this->admin->id, 'gambar' => $gambar,
        ]));
    }
}
