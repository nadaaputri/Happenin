<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\UploadedFile;

class AdminEventValidationTest extends AdminEventTestCase
{
    public function test_tambah_event_kosong_ditolak(): void
    {
        $this->actingAs($this->admin)->post(route('dashboard.store'), [])
            ->assertSessionHasErrors(['judul', 'deskripsi', 'tanggal_event', 'lokasi', 'category_id']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        $file = UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf');

        $this->actingAs($this->admin)
            ->post(route('dashboard.store'), $this->dataEvent(['gambar' => $file]))
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('events', 0);
    }

    public function test_ubah_dengan_gambar_terlalu_besar_ditolak(): void
    {
        $event = $this->buatEvent('lama.jpg');
        $file = UploadedFile::fake()->image('besar.jpg')->size(6000);

        $this->actingAs($this->admin)
            ->put(route('dashboard.update', $event->id), $this->dataEvent(['gambar' => $file]))
            ->assertSessionHasErrors('gambar');

        $this->assertSame('lama.jpg', $event->refresh()->gambar);
        $this->assertFileExists(public_path('img/lama.jpg'));
    }
}
