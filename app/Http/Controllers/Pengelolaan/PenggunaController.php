<?php

namespace App\Http\Controllers\Pengelolaan;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        $penggunas = $query->latest()->paginate(10);

        return view('pengelolaan.pengguna.index', compact('penggunas'));
    }

    public function destroy(User $pengguna)
    {
        $pengguna->delete();
        return response()->json(['message' => 'Pengguna berhasil dihapus']);
    }
}
