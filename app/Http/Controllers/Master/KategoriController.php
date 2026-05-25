<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('laporan')->latest()->paginate(10);
        return view('master.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
            'ikon'          => 'nullable|string|max:50',
            'deskripsi'     => 'nullable|string|max:255',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        Kategori::create($request->only(['nama_kategori', 'ikon', 'deskripsi', 'status']));

        return response()->json(['message' => 'Kategori berhasil ditambahkan.'], 201);
    }

    public function show(Kategori $kategori)
    {
        return response()->json($kategori);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $kategori->id,
            'ikon'          => 'nullable|string|max:50',
            'deskripsi'     => 'nullable|string|max:255',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        $kategori->update($request->only(['nama_kategori', 'ikon', 'deskripsi', 'status']));

        return response()->json(['message' => 'Kategori berhasil diperbarui.']);
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->laporan()->count() > 0) {
            return response()->json(['message' => 'Kategori tidak dapat dihapus karena masih memiliki laporan.'], 422);
        }

        $kategori->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}