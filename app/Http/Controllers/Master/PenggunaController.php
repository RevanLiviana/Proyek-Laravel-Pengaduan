<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunas = User::latest()->paginate(10);
        return view('master.pengguna.index', compact('penggunas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:super_admin,admin,mahasiswa,dosen,staf,umum',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return response()->json(['message' => 'Pengguna berhasil ditambahkan.'], 201);
    }

    public function show(User $pengguna)
    {
        return response()->json($pengguna);
    }

    public function update(Request $request, User $pengguna)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $pengguna->id,
            'password' => 'nullable|string|min:8',
            'role'     => 'required|in:super_admin,admin,mahasiswa,dosen,staf,umum',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        $data = [
            'name'   => $request->nama,
            'email'  => $request->email,
            'role'   => $request->role,
            'status' => $request->status,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);
        return response()->json(['message' => 'Pengguna berhasil diperbarui.']);
    }

    public function destroy(User $pengguna)
    {
        $pengguna->delete();
        return response()->json(['message' => 'Pengguna berhasil dihapus.']);
    }
}
