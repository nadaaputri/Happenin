<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    public function landing()
    {
        $events = Event::latest()->paginate(6);
        $categories = Category::all();

        return view('landing.index', compact('events', 'categories'));
    }

    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();
        $events = Event::where('category_id', $category->id)->latest()->paginate(6);
        return view('events.by-category', compact('events', 'category'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }
    
}
