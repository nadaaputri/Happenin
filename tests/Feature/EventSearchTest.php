<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EventSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_search_filters_events_by_judul(): void
    {
        Http::fake([
            '*' => Http::response([], 200),
        ]);

        $user = User::factory()->create();
        $category = Category::create([
            'nama' => 'Musik',
            'slug' => 'musik',
            'ikon' => 'music',
            'warna' => '#6366f1',
        ]);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Konser Jazz Bandung',
            'deskripsi' => 'Konser musik jazz',
            'tanggal_event' => now()->addDays(5)->format('Y-m-d'),
            'lokasi' => 'Bandung',
            'gambar' => null,
        ]);

        Event::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Workshop Coding Laravel',
            'deskripsi' => 'Belajar Laravel bareng',
            'tanggal_event' => now()->addDays(6)->format('Y-m-d'),
            'lokasi' => 'Bandung',
            'gambar' => null,
        ]);

        $response = $this->get('/?search=Jazz');

        $response->assertStatus(200);
        $response->assertSee('Konser Jazz Bandung');
        $response->assertDontSee('Workshop Coding Laravel');
    }
}
