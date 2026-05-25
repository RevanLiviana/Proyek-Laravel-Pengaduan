<?php

namespace App\Http\Controllers\Pengelolaan;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Master\Kategori;
use App\Models\Master\Petugas;
use Illuminate\Http\Request;

class ManajemenLaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['kategori']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $laporans  = $query->latest()->paginate(10);
        $kategoris = Kategori::where('status', 'aktif')->get();
        $petugas   = Petugas::where('status', 'aktif')->get();

        return view('pengelolaan.laporan.index', compact('laporans', 'kategoris', 'petugas'));
    }

    public function show($id)
    {
        $laporan = Laporan::with('kategori')->findOrFail($id);
        return response()->json($laporan);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update(['status' => $request->status]);

        return response()->json(['message' => 'Status laporan berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();
        return response()->json(['message' => 'Laporan berhasil dihapus.']);
    }
}