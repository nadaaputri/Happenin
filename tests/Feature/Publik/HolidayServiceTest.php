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
}