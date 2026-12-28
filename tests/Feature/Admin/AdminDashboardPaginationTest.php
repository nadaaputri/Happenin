<?php

namespace Tests\Feature\Admin;

use App\Models\Event;

class AdminDashboardPaginationTest extends AdminEventTestCase
{
    public function test_dashboard_menampilkan_link_dan_halaman_kedua_saat_ada_sepuluh_event(): void
    {
        $eventHalamanDua = Event::create($this->dataEvent([
            'user_id' => $this->admin->id,
            'judul' => 'Event Halaman Dua',
        ]));
        $eventHalamanDua->forceFill(['created_at' => now()->subMinute()])->save();

        for ($i = 0; $i < 9; $i++) {
            $this->buatEvent();
        }

        $halamanSatu = $this->actingAs($this->admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee(route('dashboard.index', ['page' => 2]))
            ->assertDontSee('Event Halaman Dua');

        $this->assertCount(9, $halamanSatu->viewData('events'));

        $halamanDua = $this->actingAs($this->admin)
            ->get(route('dashboard.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Event Halaman Dua');

        $this->assertCount(1, $halamanDua->viewData('events'));
    }
}
