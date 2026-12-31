<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class C01SearchPrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_search_does_not_leak_user_relation(): void
    {
        Http::fake(['*' => Http::response([], 200)]);

        $user = User::factory()->create([
            'nama' => 'Admin Rahasia',
            'email' => 'rahasia@example.com',
            'role' => 'admin',
        ]);

        $category = Category::create([
            'nama' => 'Musik',
            'slug' => 'musik',
            'ikon' => 'music',
            'warna' => '#ff0000',
        ]);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Konser Bandung',
            'deskripsi' => 'Deskripsi event',
            'tanggal_event' => now()->addDays(2),
            'lokasi' => 'Bandung',
            'gambar' => null,
        ]);

        $response = $this->getJson('/ajax/search?keyword=Konser');

        $response->assertStatus(200);
        $response->assertJsonMissingPath('0.user');
        $response->assertDontSee('rahasia@example.com');
    }
}
