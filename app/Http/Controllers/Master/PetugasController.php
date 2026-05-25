<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Petugas;
use App\Models\Master\Unit;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::with('unit')->latest()->paginate(10);
        $units   = Unit::where('status', 'aktif')->get();
        return view('master.petugas.index', compact('petugas', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'nip'      => 'required|string|max:30|unique:petugas,nip',
            'email'    => 'required|email|unique:petugas,email',
            'unit_id'  => 'required|exists:units,id',
            'telepon'  => 'nullable|string|max:20',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        Petugas::create($request->only(['nama', 'nip', 'email', 'unit_id', 'telepon', 'status']));

        return response()->json(['message' => 'Petugas berhasil ditambahkan.'], 201);
    }

    public function show(Petugas $petugas)
    {
        return response()->json($petugas->load('unit'));
    }

    public function update(Request $request, Petugas $petugas)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'nip'      => 'required|string|max:30|unique:petugas,nip,' . $petugas->id,
            'email'    => 'required|email|unique:petugas,email,' . $petugas->id,
            'unit_id'  => 'required|exists:units,id',
            'telepon'  => 'nullable|string|max:20',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        $petugas->update($request->only(['nama', 'nip', 'email', 'unit_id', 'telepon', 'status']));

        return response()->json(['message' => 'Petugas berhasil diperbarui.']);
    }

    public function destroy(Petugas $petugas)
    {
        $petugas->delete();
        return response()->json(['message' => 'Petugas berhasil dihapus.']);
    }
}