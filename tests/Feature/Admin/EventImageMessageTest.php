<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;

class EventImageMessageTest extends AdminEventTestCase
{
    public static function gambarSalah(): array
    {
        return [
            'bukan gambar' => [fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'), 'File yang diupload harus berupa gambar.'],
            'format salah' => [fn () => UploadedFile::fake()->image('a.gif'), 'Format gambar harus JPG atau PNG.'],
            'terlalu besar' => [fn () => UploadedFile::fake()->image('a.jpg')->size(6000), 'Ukuran gambar maksimal 5 MB.'],
            'gagal unggah' => [
                fn () => new UploadedFile(__FILE__, 'a.jpg', 'image/jpeg', UPLOAD_ERR_INI_SIZE, true),
                'Gagal mengunggah gambar. Ukuran file mungkin melebihi batas upload server.',
            ],
        ];
    }

    #[DataProvider('gambarSalah')]
    public function test_pesan_gambar_sama_di_tambah_dan_ubah(callable $buatFile, string $pesan): void
    {
        $event = $this->buatEvent();
        $this->actingAs($this->admin);

        $this->post(route('dashboard.store'), $this->dataEvent(['gambar' => $buatFile()]))
            ->assertSessionHasErrors(['gambar' => $pesan]);

        $this->put(route('dashboard.update', $event->id), $this->dataEvent(['gambar' => $buatFile()]))
            ->assertSessionHasErrors(['gambar' => $pesan]);
    }
}
