<?php

namespace Tests\Feature\Publik;

use PHPUnit\Framework\Attributes\DataProvider;

class HolidayLabelTest extends PublicEventTestCase
{
    public static function tanggal(): array
    {
        return [
            'akhir pekan' => ['2027-01-16', true],
            'hari biasa' => ['2027-01-18', false],
            'libur nasional' => ['2027-01-19', true],
            'bukan libur nasional' => ['2027-01-20', false],
        ];
    }

    #[DataProvider('tanggal')]
    public function test_status_libur_di_detail(string $tanggal, bool $libur): void
    {
        $event = $this->buatEvent(['tanggal_event' => $tanggal]);

        $response = $this->get('/event/'.$event->id)->assertOk();

        $this->assertSame($libur, $response->viewData('event')->is_holiday);
        $response->assertSee($libur ? 'Hari Libur' : 'Hari Kerja');
    }

    public function test_status_libur_di_beranda_dan_halaman_kategori(): void
    {
        $this->buatEvent(['tanggal_event' => '2027-01-19']);

        foreach (['/', '/category/musik'] as $url) {
            $this->assertTrue($this->get($url)->viewData('events')->first()->is_holiday);
        }
    }
}
