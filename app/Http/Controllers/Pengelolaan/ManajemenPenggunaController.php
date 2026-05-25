<?php

namespace App\Http\Controllers\Pengelolaan;

use App\Http\Controllers\Controller;
use App\Models\Master\Pengguna;
use Illuminate\Http\Request;

class ManajemenPenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penggunas = $query->latest()->paginate(10);
        return view('pengelolaan.pengguna.index', compact('penggunas'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pengguna = Pengguna::findOrFail($id);
        $pengguna->update(['status' => $request->status]);

        return response()->json(['message' => 'Status pengguna berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        if ($pengguna->laporan()->count() > 0) {
            return response()->json(['message' => 'Pengguna tidak dapat dihapus karena masih memiliki laporan.'], 422);
        }

        $pengguna->delete();
        return response()->json(['message' => 'Pengguna berhasil dihapus.']);
    }
}