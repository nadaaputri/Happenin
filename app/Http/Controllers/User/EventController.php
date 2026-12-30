<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Services\HolidayService;

class EventController extends Controller
{
    public function __construct(private HolidayService $holidayService)
    {
    }

    public function show($id)
    {
        $event = Event::with('category')->findOrFail($id);
        $this->holidayService->tandaiLibur($event);

        return view('events.show', compact('event'));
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

        $events->getCollection()->transform(
            fn($event) => $this->holidayService->tandaiLibur($event)
        );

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

        $events->getCollection()->transform(
            fn($event) => $this->holidayService->tandaiLibur($event)
        );
        $events->appends(['category' => $slug]);

        return view('landing.index', compact('events', 'categories', 'category'));
    }
}