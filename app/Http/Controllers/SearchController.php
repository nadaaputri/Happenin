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
            ->where('tanggal_event', '>=', now()) 
            ->limit(6)
            ->get();
        return response()->json($events); 
    }
}