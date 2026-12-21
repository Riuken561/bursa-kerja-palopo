<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelamar extends Model
{
    use HasFactory;

    protected $table = 'pelamars';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nik',
        'email',
        'no_hp',
        'jenis_kelamin',
        'tanggal_lahir',
        'kecamatan',
        'alamat',
        'pendidikan_terakhir',
        'keahlian',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lamarans()
    {
        return $this->hasMany(Lamaran::class, 'pelamar_id');
    }

    public function pendaftaranPelatihans()
    {
        return $this->hasMany(PendaftaranPelatihan::class, 'pelamar_id');
    }
}