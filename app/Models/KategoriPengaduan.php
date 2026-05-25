<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriPengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kategori_pengaduans';

    protected $fillable = [
        'nama',
        'ikon',
        'warna',     // 'blue' | 'green' | 'red' | 'amber' | 'purple'
        'deskripsi',
        'status',    // 'aktif' | 'nonaktif'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ─── Relasi ──────────────────────────────────────────────

    /**
     * Laporan yang masuk pada kategori ini.
     */
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'kategori_id');
    }

    // ─── Scopes ──────────────────────────────────────────────

    /**
     * Hanya kategori yang berstatus aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // ─── Accessors ───────────────────────────────────────────

    /**
     * Label status yang mudah dibaca.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'aktif' ? 'Aktif' : 'Nonaktif';
    }
}