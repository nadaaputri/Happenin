<?php

namespace Tests\Feature\Publik;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

abstract class PublicEventTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Category $musik;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo('2027-01-01');
        Http::preventStrayRequests();
        Http::fake(['api-harilibur.vercel.app/*' => $this->responApi()]);
        $this->user = User::factory()->create();
        $this->musik = $this->buatKategori('musik');
    }

    protected function responApi()
    {
        return Http::response([
            ['holiday_date' => '2027-01-19', 'is_national_holiday' => true],
            ['holiday_date' => '2027-01-20', 'is_national_holiday' => false],
        ]);
    }

    protected function buatKategori(string $slug): Category
    {
        return Category::create([
            'nama' => ucfirst($slug), 'slug' => $slug, 'ikon' => $slug, 'warna' => 'blue',
        ]);
    }

    protected function buatEvent(array $ubah = []): Event
    {
        return Event::create(array_merge([
            'user_id' => $this->user->id, 'category_id' => $this->musik->id,
            'judul' => 'Konser Bandung', 'deskripsi' => 'Deskripsi event',
            'tanggal_event' => '2027-01-18', 'lokasi' => 'Bandung',
        ], $ubah));
    }
}
