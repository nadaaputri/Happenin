<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;


class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category', 'user')->latest()->paginate(9);
        return view('dashboard.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('dashboard.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'         => 'required|string|max:100',
            'deskripsi'     => 'required',
            'tanggal_event' => 'required|date',
            'lokasi'        => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'gambar.image' => 'File yang diupload harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'gambar.max'   => 'Ukuran gambar maksimal 5 MB.',
        ]);



        // upload gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $gambarPath = $filename;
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

        return redirect()->route('dashboard.index')->with('success', 'Event berhasil ditambahkan');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $categories = Category::all();
        return view('dashboard.edit', compact('event', 'categories'));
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
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'gambar.uploaded' => 'Gagal mengunggah gambar. Pastikan ukuran file tidak melebihi batas upload server (cek php.ini, default biasanya 2MB).',
            'gambar.max'      => 'Ukuran gambar tidak boleh lebih dari 5MB.', 
        ]);

        //upload gambar baru
        if($request->hasFile('gambar')) {
            if($event->gambar) {
                // hapus gambar lama di public/img
                $oldPath = public_path('img/' . $event->gambar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $event->gambar = $filename;
        }

        $event->update([
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'tanggal_event' => $request->tanggal_event,
            'lokasi'        => $request->lokasi,
            'category_id'   => $request->category_id,
        ]);

        return redirect()->route('dashboard.index')->with('success', 'Event berhasil diperbarui');
        
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        
        //hapus gambar
        if($event->gambar) {
            $gambarPath = public_path('img/' . $event->gambar);
            if (File::exists($gambarPath)) {
                File::delete($gambarPath);
            }
        }

        $event->delete();
        return redirect()->route('dashboard.index')->with('success', 'Event berhasil dihapus');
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
