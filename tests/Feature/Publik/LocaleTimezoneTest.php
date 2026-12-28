<?php

namespace Tests\Feature\Publik;

class LocaleTimezoneTest extends PublicEventTestCase
{
    public function test_konfigurasi_locale_dan_timezone_aplikasi(): void
    {
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id', app()->getLocale());
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', date_default_timezone_get());
    }

    public function test_tanggal_event_ditampilkan_dalam_bahasa_indonesia(): void
    {
        $event = $this->buatEvent(['tanggal_event' => '2027-08-17']);

        $this->get('/')
            ->assertOk()
            ->assertSee('17 Agustus 2027');

        $this->get('/event/'.$event->id)
            ->assertOk()
            ->assertSee('Selasa, 17 Agustus 2027');
    }
}
