<?php

namespace Tests\Feature\Publik;

use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
class HolidayApiFailureTest extends PublicEventTestCase
{
    protected function responApi()
    {
        return Http::response(null, 500);
    }

    public function test_halaman_tetap_tampil_saat_api_libur_gagal(): void
    {
        $event = $this->buatEvent(['tanggal_event' => '2027-01-19']);

        $response = $this->get('/event/'.$event->id)->assertOk();

        $this->assertFalse($response->viewData('event')->is_holiday);
    }
}
