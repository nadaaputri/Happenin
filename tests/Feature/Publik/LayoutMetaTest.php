<?php

namespace Tests\Feature\Publik;

use App\Models\User;

class LayoutMetaTest extends PublicEventTestCase
{
    public function test_judul_tab_detail_memakai_judul_event_yang_di_escape(): void
    {
        $event = $this->buatEvent(['judul' => '<b>Uji</b>']);

        $this->get(route('events.show', $event->id))
            ->assertOk()
            ->assertSee('<title>&lt;b&gt;Uji&lt;/b&gt;</title>', false);
    }

    public function test_dashboard_memiliki_meta_viewport(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('name="viewport"', false);
    }

    public function test_tabel_dashboard_bisa_digeser_di_layar_kecil(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('overflow-x-auto', false);
    }
}
