<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Services\HolidayService;

class SearchController extends Controller
{
    public function __construct(private HolidayService $holidayService)
    {
    }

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
        $events->transform(
            fn($event) => $this->holidayService->tandaiLibur($event)
        );

        return response()->json($events);
    }
}