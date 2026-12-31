<?php

namespace Tests\Feature\Publik;

use App\Models\User;

class SwiperInitTest extends PublicEventTestCase
{
    public function test_beranda_menginisialisasi_swiper_satu_kali(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'new Swiper('));
    }

    public function test_halaman_tanpa_hero_tidak_memanggil_swiper(): void
    {
        $event = $this->buatEvent();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get(route('events.show', $event->id))->assertOk()->assertDontSee('new Swiper(', false);
        $this->get(route('events.byCategory', 'musik'))->assertOk()->assertDontSee('new Swiper(', false);
        $this->actingAs($admin)->get(route('dashboard.index'))->assertOk()->assertDontSee('new Swiper(', false);
    }
}
