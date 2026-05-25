<?php

namespace App\Http\Controllers;

use App\Models\Laporan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanPengaduanController extends Controller
{
    public function index()
    {
        $kategoris = \App\Models\Master\Kategori::where('status', 'aktif')->get();
        return view('laporan.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:200',
            'kategori'   => 'required|string',
            'lokasi'     => 'required|string|max:200',
            'deskripsi'  => 'required|string',
            'tanggal'    => 'required|date',
        ]);

        Laporan::create([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'lokasi'    => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'tanggal'   => $request->tanggal,
            'status'    => 'Dikirim',
            'user_id'   => Auth::id(),
        ]);

        return redirect()->route('riwayat.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function riwayat()
    {
        $laporans = Laporan::where('user_id', Auth::id())->orderBy('id', 'desc')->paginate(10);
        return view('laporan.riwayat', compact('laporans'));
    }
}
