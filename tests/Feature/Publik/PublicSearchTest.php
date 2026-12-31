<?php

namespace Tests\Feature\Publik;

class PublicSearchTest extends PublicEventTestCase
{
    public function test_pencarian_hanya_mengembalikan_judul_yang_cocok(): void
    {
        $this->buatEvent(['judul' => 'Festival Kopi']);
        $this->buatEvent(['judul' => 'Konser Jazz']);

        $this->getJson('/ajax/search?keyword=Kopi')->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.judul', 'Festival Kopi')
            ->assertJsonPath('0.is_holiday', false);
    }

    public function test_pencarian_tidak_memuat_event_yang_sudah_lewat(): void
    {
        $this->buatEvent(['tanggal_event' => '2026-12-01']);

        $this->getJson('/ajax/search?keyword=Konser')->assertOk()->assertJsonCount(0);
    }

    public function test_pencarian_dibatasi_enam_hasil(): void
    {
        for ($i = 0; $i < 7; $i++) {
            $this->buatEvent();
        }

        $this->getJson('/ajax/search?keyword=Konser')->assertOk()->assertJsonCount(6);
    }
}
