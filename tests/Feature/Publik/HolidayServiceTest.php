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
}