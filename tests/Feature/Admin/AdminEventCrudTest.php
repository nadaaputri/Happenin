<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\UploadedFile;

class AdminEventCrudTest extends AdminEventTestCase
{
    public function test_tambah_event_menyimpan_data_dan_gambar(): void
    {
        $data = $this->dataEvent(['gambar' => UploadedFile::fake()->image('poster.jpg')]);

        $this->actingAs($this->admin)->post(route('dashboard.store'), $data)
            ->assertRedirect(route('dashboard.index'));

        $this->assertDatabaseHas('events', ['judul' => 'Konser Bandung', 'user_id' => $this->admin->id]);
        $gambar = $this->category->events()->first()->gambar;
        $this->assertStringEndsWith('_poster.jpg', $gambar);
        $this->assertFileExists(public_path('img/'.$gambar));
    }

    public function test_ubah_tanpa_gambar_baru_mempertahankan_gambar_lama(): void
    {
        $event = $this->buatEvent('lama.jpg');

        $this->actingAs($this->admin)
            ->put(route('dashboard.update', $event->id), $this->dataEvent(['judul' => 'Baru']))
            ->assertRedirect(route('dashboard.index'));

        $this->assertDatabaseHas('events', ['judul' => 'Baru', 'gambar' => 'lama.jpg']);
        $this->assertFileExists(public_path('img/lama.jpg'));
    }

    public function test_ubah_dengan_gambar_baru_menghapus_gambar_lama(): void
    {
        $event = $this->buatEvent('lama.jpg');
        $data = $this->dataEvent(['gambar' => UploadedFile::fake()->image('baru.png')]);

        $this->actingAs($this->admin)->put(route('dashboard.update', $event->id), $data);

        $this->assertFileDoesNotExist(public_path('img/lama.jpg'));
        $this->assertStringEndsWith('_baru.png', $event->refresh()->gambar);
        $this->assertFileExists(public_path('img/'.$event->gambar));
    }

    public function test_hapus_event_menghapus_data_dan_gambar(): void
    {
        $event = $this->buatEvent('lama.jpg');

        $this->actingAs($this->admin)->delete(route('dashboard.destroy', $event->id))
            ->assertRedirect(route('dashboard.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        $this->assertFileDoesNotExist(public_path('img/lama.jpg'));
    }

    public function test_admin_bisa_mengunduh_laporan_pdf(): void
    {
        $this->buatEvent('lama.jpg');

        $this->actingAs($this->admin)->get(route('dashboard.events.download-pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_hapus_event_tanpa_gambar_berhasil(): void
    {
        $event = $this->buatEvent();

        $this->actingAs($this->admin)->delete(route('dashboard.destroy', $event->id))
            ->assertRedirect(route('dashboard.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_ubah_event_tanpa_gambar_bisa_menambah_gambar(): void
    {
        $event = $this->buatEvent();
        $data = $this->dataEvent(['gambar' => UploadedFile::fake()->image('baru.png')]);

        $this->actingAs($this->admin)->put(route('dashboard.update', $event->id), $data)
            ->assertRedirect(route('dashboard.index'));

        $this->assertStringEndsWith('_baru.png', $event->refresh()->gambar);
        $this->assertFileExists(public_path('img/'.$event->gambar));
    }
}
