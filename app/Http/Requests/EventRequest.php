<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses admin sudah dijaga middleware di route.
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'         => 'required|string|max:100',
            'deskripsi'     => 'required',
            'tanggal_event' => 'required|date',
            'lokasi'        => 'required|max:255',
            'category_id'   => 'required|exists:categories,id',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'gambar.image'    => 'File yang diupload harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus JPG atau PNG.',
            'gambar.max'      => 'Ukuran gambar maksimal 5 MB.',
            'gambar.uploaded' => 'Gagal mengunggah gambar. Ukuran file mungkin melebihi batas upload server.',
        ];
    }
}