<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    use HasFactory;

    protected $table = 'pelatihans';

    protected $fillable = [
        'kategori_pekerjaan_id',
        'nama_pelatihan',
        'penyelenggara',
        'lokasi',
        'metode',
        'biaya',
        'kuota',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function kategoriPekerjaan()
    {
        return $this->belongsTo(KategoriPekerjaan::class, 'kategori_pekerjaan_id');
    }

    public function pendaftaranPelatihans()
    {
        return $this->hasMany(PendaftaranPelatihan::class, 'pelatihan_id');
    }
}