<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = ['nama_unit', 'deskripsi', 'status'];

    public function petugas()
    {
        return $this->hasMany(Petugas::class, 'unit_id');
    }
}