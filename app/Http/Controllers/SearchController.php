<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event; 
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class SearchController extends Controller
{
    // Method untuk Admin
    public function searchAdmin(Request $request)
    {
        $query = $request->get('keyword');
        $events = Event::with('category')
                ->where('judul', 'LIKE', "%{$query}%")
                ->get();
        return response()->json($events); 
    }

    // Method untuk Publik
    public function searchPublic(Request $request)
    {
        $query = $request->get('keyword');
        $events = Event::with('category')
            ->where('judul', 'LIKE', "%{$query}%")
            ->where('tanggal_event', '>=', today())
            ->limit(6)
            ->get();

        // Tambahkan logic is_holiday
        $events->transform(function ($event) {
            $event->is_holiday = $this->isHoliday(
                Carbon::parse($event->tanggal_event)->format('Y-m-d')
            );
            return $event;
        });

        return response()->json($events); 
    }

    private function isHoliday($date)
    {
        $carbonDate = Carbon::parse($date);
        if ($carbonDate->isWeekend()) {
            return true;
        }

        static $holidays = null;
        if ($holidays === null) {
            try {
                $response = Http::get('https://api-harilibur.vercel.app/api');
                if ($response->successful()) {
                    $holidays = $response->json();
                } else {
                    $holidays = [];
                }
            } catch (\Exception $e) {
                $holidays = [];
            }
        }

        foreach ($holidays as $holiday) {
            if (
                isset($holiday['holiday_date']) && 
                $holiday['holiday_date'] === $date &&
                isset($holiday['is_national_holiday']) && 
                $holiday['is_national_holiday'] === true
            ) {
                return true;
            }
        }

        return false;
    }
}