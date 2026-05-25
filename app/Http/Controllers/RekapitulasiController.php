<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class RekapitulasiController extends Controller
{
    public function index()
    {
        $total      = Laporan::count();
        $dikirim    = Laporan::where('status', 'Dikirim')->count();
        $diproses   = Laporan::where('status', 'Diproses')->count();
        $selesai    = Laporan::where('status', 'Selesai')->count();
        $ditolak    = Laporan::where('status', 'Ditolak')->count();
        $perKategori = Laporan::selectRaw('kategori, count(*) as total')
                        ->groupBy('kategori')->get();

        return view('rekapitulasi.index', compact(
            'total','dikirim','diproses','selesai','ditolak','perKategori'
        ));
    }

    public function export()
    {
        $laporans = Laporan::latest()->get();

        $csv = "No,Judul,Kategori,Lokasi,Tanggal,Status\n";
        foreach ($laporans as $i => $l) {
            $csv .= ($i+1).",\"{$l->judul}\",\"{$l->kategori}\",\"{$l->lokasi}\",{$l->tanggal},{$l->status}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="laporan-'.date('Y-m-d').'.csv"');
    }
}
