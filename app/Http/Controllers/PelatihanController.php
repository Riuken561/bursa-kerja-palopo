<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Pelatihan;
use App\Models\PendaftaranPelatihan;
use Illuminate\Support\Facades\Auth;

class PelatihanController extends Controller
{
    public function index()
    {
        $pelatihans = Pelatihan::with('kategoriPekerjaan')
            ->where('status', 'dibuka')
            ->latest()
            ->get();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('pelatihan', compact('pelatihans', 'kategoris'));
    }

    public function show(Pelatihan $pelatihan)
    {
        if ($pelatihan->status !== 'dibuka') {
            abort(404);
        }

        $pelatihan->load('kategoriPekerjaan');

        $pendaftaranSaya = null;
        if (Auth::check() && Auth::user()->role === 'pelamar' && Auth::user()->pelamar) {
            $pendaftaranSaya = PendaftaranPelatihan::where('pelamar_id', Auth::user()->pelamar->id)
                ->where('pelatihan_id', $pelatihan->id)
                ->first();
        }

        $jumlahPeserta = PendaftaranPelatihan::where('pelatihan_id', $pelatihan->id)
            ->where('status', '!=', 'batal')
            ->count();

        $kuotaPenuh = $pelatihan->kuota && $jumlahPeserta >= $pelatihan->kuota;

        return view('pelatihan-detail', compact(
            'pelatihan',
            'pendaftaranSaya',
            'jumlahPeserta',
            'kuotaPenuh'
        ));
    }
}