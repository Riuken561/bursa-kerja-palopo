<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'kategori_pekerjaans';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function lowongans()
    {
        return $this->hasMany(Lowongan::class, 'kategori_pekerjaan_id');
    }

    public function pelatihans()
    {
        return $this->hasMany(Pelatihan::class, 'kategori_pekerjaan_id');
    }
}