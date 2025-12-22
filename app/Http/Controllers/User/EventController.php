<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    public function show($id)
    {
        $event = Event::with('category')->findOrFail($id);
        return view('events.show', compact('event'));
    }
    // Method index() untuk landing page dan menampilkan event + kategori
    public function index(Request $request)
    {
        // Ambil semua kategori (untuk tombol/ikon kategori)
        $categories = Category::all();

        // Siapkan query builder event dengan eager loading category
        $query = Event::with('category')->latest();

        // Filter kategori jika ada request ?category=slug
        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Pagination, 6 item per halaman, dan append query string supaya filter tidak hilang
        $events = $query->paginate(6)->appends($request->query());

        // Kirim data ke view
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

        // Agar pagination tetap membawa kategori slug di query string
        $events->appends(['category' => $slug]);

        return view('landing.index', compact('events', 'categories', 'category'));
    }
}