<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EventImageUrlTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2027-01-01');
        Http::preventStrayRequests();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->category = Category::create([
            'nama' => 'Musik',
            'slug' => 'musik',
            'ikon' => 'music',
            'warna' => 'blue',
        ]);
    }

    private function buatEvent(?string $gambar): Event
    {
        return Event::create([
            'user_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'judul' => 'Konser Bandung',
            'deskripsi' => 'Deskripsi event',
            // Pakai akhir pekan agar isHoliday() tidak mengisi cache static $holidays lintas test.
            'tanggal_event' => '2027-01-16',
            'lokasi' => 'Bandung',
            'gambar' => $gambar,
        ]);
    }

    public function test_semua_view_dan_endpoint_search_menggunakan_accessor_image_url(): void
    {
        $event = $this->buatEvent('poster.jpg');
        $expectedUrl = asset('img/poster.jpg');

        $this->assertSame($expectedUrl, $event->image_url);

        $this->get('/')
            ->assertOk()
            ->assertSee('src="' . $expectedUrl . '"', false);

        $this->get(route('events.show', $event->id))
            ->assertOk()
            ->assertSee('src="' . $expectedUrl . '"', false);

        $this->actingAs($this->admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('src="' . $expectedUrl . '"', false);

        $this->actingAs($this->admin)
            ->get(route('dashboard.edit', $event->id))
            ->assertOk()
            ->assertSee('src="' . $expectedUrl . '"', false);

        $this->getJson('/ajax/search?keyword=Konser')
            ->assertOk()
            ->assertJsonPath('0.image_url', $expectedUrl);

        $this->actingAs($this->admin)
            ->getJson('/ajax/admin/search?keyword=Konser')
            ->assertOk()
            ->assertJsonPath('0.image_url', $expectedUrl);
    }

    public function test_accessor_image_url_null_menampilkan_fallback_di_view_dan_json(): void
    {
        $event = $this->buatEvent(null);

        $this->assertNull($event->image_url);

        $this->get(route('events.show', $event->id))
            ->assertOk()
            ->assertSee('No Image');

        $this->actingAs($this->admin)
            ->get(route('dashboard.edit', $event->id))
            ->assertOk()
            ->assertDontSee('Gambar Saat Ini:');

        $this->getJson('/ajax/search?keyword=Konser')
            ->assertOk()
            ->assertJsonPath('0.image_url', null);

        $this->actingAs($this->admin)
            ->getJson('/ajax/admin/search?keyword=Konser')
            ->assertOk()
            ->assertJsonPath('0.image_url', null);
    }
}
