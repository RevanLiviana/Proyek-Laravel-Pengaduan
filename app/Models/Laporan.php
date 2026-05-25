<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'kategori',      // kolom lama (string) — tetap dipertahankan
        'kategori_id',   // kolom baru (foreign key ke tabel kategoris)
        'lokasi',
        'tanggal',
        'status'
    ];

    /**
     * Relasi ke Model Kategori
     * Laporan belongsTo Kategori (many-to-one)
     */
    public function kategori()
    {
        return $this->belongsTo(\App\Models\Master\Kategori::class, 'kategori_id');
    }
}