<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Support\Facades\Auth;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::with(['kategoriPekerjaan', 'profilPerusahaan'])
            ->where('status', 'aktif')
            ->latest()
            ->get();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('lowongan', compact('lowongans', 'kategoris'));
    }

    public function show(Lowongan $lowongan)
    {
        if ($lowongan->status !== 'aktif') {
            abort(404);
        }

        $lowongan->load(['kategoriPekerjaan', 'profilPerusahaan']);

        $lamaranSaya = null;
        if (Auth::check() && Auth::user()->role === 'pelamar' && Auth::user()->pelamar) {
            $lamaranSaya = Lamaran::where('pelamar_id', Auth::user()->pelamar->id)
                ->where('lowongan_id', $lowongan->id)
                ->first();
        }

        $sudahLewatBatas = $lowongan->batas_lamaran && $lowongan->batas_lamaran->lt(today());

        return view('lowongan-detail', compact('lowongan', 'lamaranSaya', 'sudahLewatBatas'));
    }
}