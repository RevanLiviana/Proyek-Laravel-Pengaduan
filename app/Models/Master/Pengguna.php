<?php

namespace App\Models\Master;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'penggunas';

    protected $fillable = ['nama', 'email', 'password', 'role', 'status'];

    protected $hidden = ['password', 'remember_token'];

    public function laporan()
    {
        return $this->hasMany(\App\Models\Laporan::class, 'pengguna_id');
    }
}