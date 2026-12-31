<?php

namespace Tests\Feature\Publik;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SearchPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_hari_ini_muncul_di_ajax_search(): void
    {
        Http::fake(['*' => Http::response([])]);

        $user = User::factory()->create();
        $category = Category::create([
            'nama' => 'Musik',
            'slug' => 'musik',
            'ikon' => 'music',
            'warna' => '#000000',
        ]);

        // Event hari ini (jam 00:00:00) -> harus muncul
        Event::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Konser Hari Ini',
            'deskripsi' => 'Deskripsi event hari ini',
            'tanggal_event' => today()->format('Y-m-d 00:00:00'),
            'lokasi' => 'Bandung',
            'gambar' => null,
        ]);

        // Event kemarin -> tidak boleh muncul
        Event::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Konser Kemarin',
            'deskripsi' => 'Deskripsi event kemarin',
            'tanggal_event' => today()->subDay()->format('Y-m-d 00:00:00'),
            'lokasi' => 'Bandung',
            'gambar' => null,
        ]);

        $response = $this->getJson('/ajax/search?keyword=Konser');

        $response->assertOk()
            ->assertJsonFragment(['judul' => 'Konser Hari Ini'])
            ->assertJsonMissing(['judul' => 'Konser Kemarin']);
    }
}
