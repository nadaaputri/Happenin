<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class EventController extends Controller
{
    public function show($id)
    {
        $event = Event::with('category')->findOrFail($id);
        
        $event->is_holiday = $this->isHoliday(
            Carbon::parse($event->tanggal_event)->format('Y-m-d')
        );

        return view('events.show', compact('event'));
    }

    private function isHoliday($date)
    {
        // 1. Cek apakah Weekend (Sabtu/Minggu)
        $carbonDate = Carbon::parse($date);
        if ($carbonDate->isWeekend()) {
            return true;
        }

        // 2. Cek apakah Hari Libur Nasional dari API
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
                $holiday['holiday_date'] === $date &&
                $holiday['is_national_holiday'] === true
            ) {
                return true;
            }
        }

        return false;
    }

    
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Event::with('category')->latest();

        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }
        $events = $query->paginate(9)->appends($request->query());

        $events->getCollection()->transform(function ($event) {
            $event->is_holiday = $this->isHoliday(
                Carbon::parse($event->tanggal_event)->format('Y-m-d')
            );
            return $event;
        });

        return view('landing.index', compact('events', 'categories'));
    }

    public function byCategory($slug)
    {
        $categories = Category::all();

        $category = Category::where('slug', $slug)->firstOrFail();

        $events = Event::with('category')
        ->where('category_id', $category->id)
        ->latest()
        ->paginate(6);

        $events->getCollection()->transform(function ($event) {
            $event->is_holiday = $this->isHoliday(
                Carbon::parse($event->tanggal_event)->format('Y-m-d')
            );
            return $event;
        });

        $events->appends(['category' => $slug]);

        return view('landing.index', compact('events', 'categories', 'category'));
    }
}