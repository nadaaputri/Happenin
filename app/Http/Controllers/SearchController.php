<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; 

class SearchController extends Controller
{
    // Method untuk Admin
    public function searchAdmin(Request $request)
    {
        $query = $request->get('keyword');
        $events = Event::where('judul', 'LIKE', "%{$query}%")->get();
        $events->map(function($event) {
            $event->image_url = asset('storage/' . $event->image);
            return $event;
        });
        return response()->json($events); 
    }

    // Method untuk Publik
    public function searchPublic(Request $request)
    {
        $query = $request->get('keyword');
        $events = Event::where('judul', 'LIKE', "%{$query}%")
            ->where('event_date', '>=', now()) 
            ->limit(6)
            ->get();
        return response()->json($events); 
    }
}