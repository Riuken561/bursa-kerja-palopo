<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;

    protected $table = 'lowongans';

    protected $fillable = [
        'kategori_pekerjaan_id',
        'perusahaan_id',
        'judul',
        'perusahaan',
        'lokasi',
        'gaji',
        'pendidikan',
        'jenis_pekerjaan',
        'deskripsi',
        'batas_lamaran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'batas_lamaran' => 'date',
        ];
    }

    public function kategoriPekerjaan()
    {
        return $this->belongsTo(KategoriPekerjaan::class, 'kategori_pekerjaan_id');
    }

    public function profilPerusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class, 'lowongan_id');
    }
}