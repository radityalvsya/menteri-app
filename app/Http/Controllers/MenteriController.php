<?php

namespace App\Http\Controllers;

use App\Models\Menteri;
use Illuminate\Http\Request;

class MenteriController extends Controller
{
    // 1. Menampilkan seluruh data menteri
    public function index()
    {
        $menteris = Menteri::latest()->paginate(10);

        return view('menteris.index', compact('menteris'));
    }

    // 2. Menampilkan halaman tambah data
    public function create()
    {
        return view('menteris.create');
    }

    // 3. Menyimpan data menteri baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menteri' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nama_kementerian' => 'required|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        Menteri::create($validated);

        return redirect()
            ->route('menteris.index')
            ->with('success', 'Data menteri berhasil ditambahkan!');
    }

    // 4. Menampilkan detail data menteri
    public function show(Menteri $menteri)
    {
        return view('menteris.show', compact('menteri'));
    }

    // 5. Menampilkan halaman edit data
    public function edit(Menteri $menteri)
    {
        return view('menteris.edit', compact('menteri'));
    }

    // 6. Memperbarui data menteri
    public function update(Request $request, Menteri $menteri)
    {
        $validated = $request->validate([
            'nama_menteri' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'nama_kementerian' => 'required|string|max:255',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $menteri->update($validated);

        return redirect()
            ->route('menteris.index')
            ->with('success', 'Data menteri berhasil diperbarui!');
    }

    // 7. Menghapus data menteri
    public function destroy(Menteri $menteri)
    {
        $menteri->delete();

        return redirect()
            ->route('menteris.index')
            ->with('success', 'Data menteri berhasil dihapus!');
    }
}
