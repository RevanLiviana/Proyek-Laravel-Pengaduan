<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::withCount('petugas')->latest()->paginate(10);
        return view('master.unit.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit'  => 'required|string|max:100|unique:units,nama_unit',
            'deskripsi'  => 'nullable|string|max:255',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        Unit::create($request->only(['nama_unit', 'deskripsi', 'status']));

        return response()->json(['message' => 'Unit/Bagian berhasil ditambahkan.'], 201);
    }

    public function show(Unit $unit)
    {
        return response()->json($unit);
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'nama_unit'  => 'required|string|max:100|unique:units,nama_unit,' . $unit->id,
            'deskripsi'  => 'nullable|string|max:255',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $unit->update($request->only(['nama_unit', 'deskripsi', 'status']));

        return response()->json(['message' => 'Unit/Bagian berhasil diperbarui.']);
    }

    public function destroy(Unit $unit)
    {
        if ($unit->petugas()->count() > 0) {
            return response()->json(['message' => 'Unit tidak dapat dihapus karena masih memiliki petugas.'], 422);
        }

        $unit->delete();

        return response()->json(['message' => 'Unit/Bagian berhasil dihapus.']);
    }
}