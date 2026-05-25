<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

    protected $fillable = ['nama', 'nip', 'email', 'unit_id', 'telepon', 'status'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}