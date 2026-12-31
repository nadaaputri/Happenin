<?php

namespace Tests\Feature\Publik;

class PublicPageTest extends PublicEventTestCase
{
    public function test_beranda_menampilkan_sembilan_event_per_halaman(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->buatEvent();
        }

        $this->assertCount(9, $this->get('/')->assertOk()->viewData('events'));
        $this->assertCount(1, $this->get('/?page=2')->viewData('events'));
    }

    public function test_beranda_bisa_difilter_per_kategori(): void
    {
        $this->buatEvent();
        $this->buatEvent(['category_id' => $this->buatKategori('seni')->id]);

        $events = $this->get('/?category=seni')->assertOk()->viewData('events');

        $this->assertSame(1, $events->total());
    }

    public function test_halaman_kategori_menampilkan_enam_event(): void
    {
        for ($i = 0; $i < 7; $i++) {
            $this->buatEvent();
        }
        $this->buatEvent(['category_id' => $this->buatKategori('seni')->id]);

        $events = $this->get('/category/musik')->assertOk()->viewData('events');

        $this->assertCount(6, $events);
        $this->assertSame(7, $events->total());
    }

    public function test_detail_menampilkan_data_event(): void
    {
        $event = $this->buatEvent(['lokasi' => 'Gedung Sate']);

        $this->get('/event/'.$event->id)->assertOk()
            ->assertSee(['Konser Bandung', 'Gedung Sate', 'Deskripsi event']);
    }

    public function test_kategori_dan_event_tidak_dikenal_menghasilkan_404(): void
    {
        $this->get('/category/tidak-ada')->assertNotFound();
        $this->get('/event/999')->assertNotFound();
    }
}
