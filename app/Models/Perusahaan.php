<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'bidang_usaha',
        'nib',
        'email',
        'no_telepon',
        'website',
        'kecamatan',
        'alamat',
        'deskripsi',
        'status_verifikasi',
        'catatan_verifikasi',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lowongans()
    {
        return $this->hasMany(Lowongan::class, 'perusahaan_id');
    }
}