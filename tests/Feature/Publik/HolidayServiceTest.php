<?php

namespace Tests\Feature\Publik;

use App\Services\HolidayService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HolidayServiceTest extends TestCase
{
    public function test_api_dipanggil_sekali_untuk_banyak_tanggal(): void
    {
        Http::fake([
            '*' => Http::response([
                ['holiday_date' => '2027-01-19', 'is_national_holiday' => true],
            ])
        ]);
        $service = new HolidayService();

        $this->assertTrue($service->isHoliday('2027-01-19'));
        $this->assertFalse($service->isHoliday('2027-01-20'));
        Http::assertSentCount(1);
    }

    public function test_data_libur_tidak_lengkap_diabaikan(): void
    {
        Http::fake(['*' => Http::response([['holiday_name' => 'Tanpa tanggal']])]);

        $this->assertFalse((new HolidayService())->isHoliday('2027-01-19'));
    }

    private function liburContoh(): array
    {
        return [['holiday_date' => '2027-01-19', 'is_national_holiday' => true]];
    }

    public function test_respons_sukses_disimpan_selama_satu_hari(): void
    {
        $this->travelTo('2027-01-05');
        Http::fake(['*' => Http::response($this->liburContoh())]);

        for ($i = 0; $i < 10; $i++) {
            $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        }
        Http::assertSentCount(1);

        $this->travelTo('2027-01-06 01:00');
        (new HolidayService())->isHoliday('2027-01-19');
        Http::assertSentCount(2);
    }

    public function test_respons_gagal_atau_kosong_tidak_disimpan(): void
    {
        Http::fake([
            '*' => Http::sequence()
                ->pushStatus(500)
                ->push([])
                ->push($this->liburContoh())
        ]);

        $this->assertFalse((new HolidayService())->isHoliday('2027-01-19'));
        $this->assertFalse((new HolidayService())->isHoliday('2027-01-19'));
        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        Http::assertSentCount(3);
    }

    public function test_tahun_libur_mengikuti_tanggal_event(): void
    {
        $this->travelTo('2026-12-30');
        Http::fake([
            '*year=2026' => Http::response([
                ['holiday_date' => '2026-12-25', 'is_national_holiday' => true],
            ]),
            '*year=2027' => Http::response($this->liburContoh()),
        ]);
        $service = new HolidayService();

        $this->assertTrue($service->isHoliday('2027-01-19'));
        $this->assertTrue($service->isHoliday('2026-12-25'));
        $this->assertFalse($service->isHoliday('2027-01-20'));
        Http::assertSentCount(2);
    }

    public function test_tanggal_api_tanpa_nol_di_depan_tetap_dikenali(): void
    {
        Http::fake([
            '*' => Http::response([
                ['holiday_date' => '2026-06-1', 'is_national_holiday' => true],
            ])
        ]);
        $service = new HolidayService();

        $this->assertTrue($service->isHoliday('2026-06-01'));
        $this->assertFalse($service->isHoliday('2026-06-02'));
        $this->assertFalse($service->isHoliday('2026-06-10'));
    }

    public function test_tanggal_api_kosong_atau_rusak_diabaikan(): void
    {
        $this->travelTo('2026-06-02');
        Http::fake([
            '*' => Http::response([
                ['holiday_date' => null, 'is_national_holiday' => true],
                ['holiday_date' => '', 'is_national_holiday' => true],
                ['holiday_date' => 'bukan tanggal', 'is_national_holiday' => true],
            ])
        ]);

        $this->assertFalse((new HolidayService())->isHoliday('2026-06-02'));
    }

    public function test_url_dan_timeout_api_mengikuti_konfigurasi(): void
    {
        config()->set('services.harilibur.url', 'https://mock-libur.test/custom-api');
        config()->set('services.harilibur.timeout', 12);

        $timeoutTerkirim = null;
        Http::preventStrayRequests();
        Http::fake([
            'mock-libur.test/custom-api*' => function ($request, $options) use (&$timeoutTerkirim) {
                $timeoutTerkirim = $options['timeout'] ?? null;

                return Http::response($this->liburContoh());
            },
        ]);

        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        $this->assertSame(12, $timeoutTerkirim);
        Http::assertSent(fn ($request) => $request->url() === 'https://mock-libur.test/custom-api?year=2027');
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'api-harilibur.vercel.app'));
    }

    public function test_durasi_cache_mengikuti_konfigurasi(): void
    {
        config()->set('services.harilibur.cache_ttl', 60);
        $this->travelTo('2027-01-05 10:00:00');
        Http::fake(['*' => Http::response($this->liburContoh())]);

        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        Http::assertSentCount(1);

        $this->travelTo('2027-01-05 10:00:30');
        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        Http::assertSentCount(1);

        $this->travelTo('2027-01-05 10:01:01');
        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        Http::assertSentCount(2);
    }

    public function test_ganti_url_tidak_menggunakan_cache_dari_url_lama(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'mock-lama.test/api*' => Http::response([
                ['holiday_date' => '2027-01-19', 'is_national_holiday' => true],
            ]),
            'mock-baru.test/api*' => Http::response([
                ['holiday_date' => '2027-01-20', 'is_national_holiday' => true],
            ]),
        ]);

        config()->set('services.harilibur.url', 'https://mock-lama.test/api');
        $this->assertTrue((new HolidayService())->isHoliday('2027-01-19'));
        $this->assertFalse((new HolidayService())->isHoliday('2027-01-20'));
        Http::assertSentCount(1);

        config()->set('services.harilibur.url', 'https://mock-baru.test/api');
        $this->assertFalse((new HolidayService())->isHoliday('2027-01-19'));
        $this->assertTrue((new HolidayService())->isHoliday('2027-01-20'));
        Http::assertSentCount(2);
    }
}