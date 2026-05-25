<?php

namespace App\Http\Controllers\Pengelolaan;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::query();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query->latest()->paginate(10);

        return view('pengelolaan.laporan.index', compact('laporans'));
    }

    public function show(Laporan $laporan)
    {
        return response()->json($laporan);
    }

    public function updateStatus(Request $request, Laporan $laporan)
    {
        $request->validate([
            'status' => 'required|in:Dikirim,Diproses,Ditolak,Selesai'
        ]);

        $laporan->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }
}
