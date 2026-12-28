<?php

namespace App\Services;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class HolidayService
{
    private const API_URL = 'https://api-harilibur.vercel.app/api';

    private ?array $holidays = null;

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

        foreach ($this->ambilLibur() as $holiday) {
            if (
                ($holiday['holiday_date'] ?? null) === $tanggal->format('Y-m-d')
                && ($holiday['is_national_holiday'] ?? null) === true
            ) {
                return true;
            }
        }

        return false;
    }

    private function ambilLibur(): array
    {
        if ($this->holidays !== null) {
            return $this->holidays;
        }

        try {
            $response = Http::get(self::API_URL);
            $this->holidays = $response->successful() ? (array) $response->json() : [];
        } catch (\Exception $e) {
            $this->holidays = [];
        }

        return $this->holidays;
    }
}