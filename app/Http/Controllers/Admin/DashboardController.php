<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function exportPDF()
    {
        $events = Event::with('category', 'user')->latest()->get();

        $pdf = Pdf::loadView('dashboard-pdf', compact('events'));

        return $pdf->download('laporan-events-' . date('Y-m-d') . '.pdf');
    }
}
