<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category', 'user')->latest()->paginate(6);
        return view('landing', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'         => 'required|string|max:100',
            'deskripsi'     => 'required',
            'tanggal_event' => 'required|date',
            'lokasi'        => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('events', 'public');
        }

        Event::create([
            'user_id'       => Auth::id(), 
            'category_id'   => $request->category_id,
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'tanggal_event' => $request->tanggal_event,
            'lokasi'        => $request->lokasi,
            'gambar'        => $gambarPath,
        ]);

        return redirect('/dashboard/events')->with('success', 'Event berhasil ditambahkan');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $categories = Category::all();
        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $request->validate([
            'judul'         => 'required|string|max:100',
            'deskripsi'     => 'required',
            'tanggal_event' => 'required|date',
            'lokasi'        => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        //upload gambar baru
        if($request->hasFile('gambar')) {
            if($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }

            $event->gambar = $request->file('gambar')->store('events', 'public');
        }

        $event->update([
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'tanggal_event' => $request->tanggal_event,
            'lokasi'        => $request->lokasi,
            'category_id'   => $request->category_id,
        ]);

        return redirect('/dashboard/events')->with('success', 'Event berhasil diperbarui');
        
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        //hapus gambar
        if($event->gambar) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();
        return redirect('/dashboard/events')->with('success', 'Event berhasil dihapus');
    }

    public function downloadPdf()
    {
        $events = Event::with('category')->get();

        $pdf = Pdf::loadView('events.events-report', compact('events'));
        $pdf->setPaper('a4', 'landscape');
        $fileName = 'laporan-events-' . date('Y-m-d') . '.pdf';

        return $pdf->download($fileName);
    }

}
