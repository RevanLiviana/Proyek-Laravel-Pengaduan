<?php
// =============================================
// FILE: app/Models/Master/Kategori.php
// =============================================
namespace App\Models\Master;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = ['nama_kategori', 'ikon', 'deskripsi', 'status'];

    public function laporan()
    {
        return $this->hasMany(\App\Models\Laporan::class, 'kategori_id');
    }
}


// =============================================
// FILE: app/Models/Master/Pengguna.php
// =============================================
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


// =============================================
// FILE: app/Models/Master/Petugas.php
// =============================================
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


// =============================================
// FILE: app/Models/Master/Unit.php
// =============================================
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