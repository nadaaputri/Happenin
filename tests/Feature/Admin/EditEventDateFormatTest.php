<?php

namespace Tests\Feature\Admin;

use App\Models\Event;

class EditEventDateFormatTest extends AdminEventTestCase
{
    public function test_halaman_edit_memformat_tanggal_event_dengan_jam_menjadi_y_m_d(): void
    {
        $event = Event::create($this->dataEvent([
            'user_id' => $this->admin->id,
            'tanggal_event' => '2027-01-15 14:30:00',
        ]));

        $this->actingAs($this->admin)
            ->get(route('dashboard.edit', $event->id))
            ->assertOk()
            ->assertSee('value="2027-01-15"', false)
            ->assertDontSee('value="2027-01-15 14:30:00"', false);
    }

    public function test_halaman_edit_mempertahankan_old_input_tanggal_saat_validasi_gagal(): void
    {
        $event = Event::create($this->dataEvent([
            'user_id' => $this->admin->id,
            'tanggal_event' => '2027-01-15 14:30:00',
        ]));

        $editUrl = route('dashboard.edit', $event->id);

        $this->actingAs($this->admin)
            ->from($editUrl)
            ->put(route('dashboard.update', $event->id), $this->dataEvent([
                'judul' => '',
                'tanggal_event' => '2027-02-20',
            ]))
            ->assertRedirect($editUrl)
            ->assertSessionHasErrors('judul');

        $this->actingAs($this->admin)
            ->get($editUrl)
            ->assertOk()
            ->assertSee('value="2027-02-20"', false)
            ->assertDontSee('value="2027-01-15"', false);
    }
}
