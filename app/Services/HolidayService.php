<?php

namespace App\Services;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HolidayService
{
    private array $holidays = [];

    public function tandaiLibur(Event $event): Event
    {
        $event->is_holiday = $this->isHoliday($event->tanggal_event);

        return $event;
    }

    public function isHoliday(string $date): bool
    {
        $tanggal = Carbon::parse($date);
        if ($tanggal->isWeekend()) {
            return true;
        }

        foreach ($this->ambilLibur($tanggal->year) as $holiday) {
            if (
                $this->normalisasiTanggal($holiday['holiday_date'] ?? null) === $tanggal->format('Y-m-d')
                && ($holiday['is_national_holiday'] ?? null) === true
            ) {
                return true;
            }
        }

        return false;
    }

    private function normalisasiTanggal(mixed $tanggal): ?string
    {
        if (!is_string($tanggal) || trim($tanggal) === '') {
            return null;
        }

        try {
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function ambilLibur(int $tahun): array
    {
        return $this->holidays[$tahun] ??= $this->muatLibur($tahun);
    }

    private function muatLibur(int $tahun): array
    {
        $url = trim((string) config('services.harilibur.url'));
        if ($url === '') {
            return [];
        }

        $kunci = 'hari_libur_' . md5($url) . "_{$tahun}";

        try {
            if ($tersimpan = Cache::get($kunci)) {
                return $tersimpan;
            }

            $timeout = max(1, (int) config('services.harilibur.timeout'));
            $cacheTtl = (int) config('services.harilibur.cache_ttl');

            $response = Http::timeout($timeout)->get($url, ['year' => $tahun]);
            $libur = $response->successful() ? (array) $response->json() : [];
            if (isset($libur[0]['holiday_date']) && $cacheTtl > 0) {
                Cache::put($kunci, $libur, now()->addSeconds($cacheTtl));
            }

            return $libur;
        } catch (\Exception $e) {
            return [];
        }
    }
}