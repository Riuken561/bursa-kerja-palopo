<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Models\Pelamar;
use App\Models\Pelatihan;
use App\Models\PendaftaranPelatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelamarAksiController extends Controller
{
    // Memastikan user login sebagai pelamar dan profilnya tersedia
    private function getPelamarLogin(): Pelamar|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()
                ->route('pelamar.login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu sebagai Pencari Kerja untuk melanjutkan.']);
        }

        if (Auth::user()->role !== 'pelamar') {
            abort(403, 'Fitur ini hanya dapat digunakan oleh akun Pencari Kerja (Pelamar).');
        }

        $pelamar = Auth::user()->pelamar;

        if (!$pelamar) {
            abort(404, 'Data profil pelamar belum terhubung dengan akun ini.');
        }

        return $pelamar;
    }

    // Mengirim lamaran pekerjaan beserta upload CV PDF (opsional)
    public function lamar(Request $request, Lowongan$lowongan)
    {
        $pelamar =$this->getPelamarLogin();
        if ($pelamar instanceof RedirectResponse) {
            return $pelamar;
        }

        if ($lowongan->status !== 'aktif') {
            return redirect()
                ->route('lowongan.index')
                ->with('error', 'Maaf, lowongan pekerjaan ini sudah ditutup.');
        }

        if ($lowongan->batas_lamaran &&$lowongan->batas_lamaran->lt(today())) {
            return back()->with('error', 'Maaf, batas waktu lamaran untuk lowongan ini sudah berakhir.');
        }

        $sudahMelamar = Lamaran::where('pelamar_id',$pelamar->id)
            ->where('lowongan_id', $lowongan->id)
            ->exists();

        if ($sudahMelamar) {
            return back()->with('error', 'Anda sudah pernah mengirim lamaran pada lowongan ini.');
        }

        $validated =$request->validate([
            'pesan_lamaran' => ['nullable', 'string', 'max:2000'],
            'file_cv' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'file_cv.mimes' => 'File CV harus berformat PDF.',
            'file_cv.max' => 'Ukuran file CV maksimal 2 MB.',
        ]);

        $pathCv = null;
        if ($request->hasFile('file_cv')) {
            $pathCv =$request->file('file_cv')->store('cv', 'public');
        }

        Lamaran::create([
            'pelamar_id' => $pelamar->id,
            'lowongan_id' => $lowongan->id,
            'pesan_lamaran' => $validated['pesan_lamaran'] ?? null,
            'file_cv' => $pathCv,
            'status' => 'dikirim',
        ]);

        return redirect()
            ->route('lowongan.show', $lowongan)
            ->with('success', 'Lamaran pekerjaan berhasil dikirim! Pantau status seleksi melalui Dashboard Pencari Kerja.');
    }

    // Mendaftar program pelatihan keterampilan
    public function daftarPelatihan(Request $request, Pelatihan$pelatihan)
    {
        $pelamar =$this->getPelamarLogin();
        if ($pelamar instanceof RedirectResponse) {
            return $pelamar;
        }

        if ($pelatihan->status !== 'dibuka') {
            return redirect()
                ->route('pelatihan.index')
                ->with('error', 'Maaf, pendaftaran program pelatihan ini sudah ditutup.');
        }

        $sudahDaftar = PendaftaranPelatihan::where('pelamar_id',$pelamar->id)
            ->where('pelatihan_id', $pelatihan->id)
            ->exists();

        if ($sudahDaftar) {
            return back()->with('error', 'Anda sudah terdaftar pada program pelatihan ini.');
        }

        // Cek ketersediaan kuota (tidak menghitung peserta yang batal)
        if ($pelatihan->kuota) {
            $jumlahTerdaftar = PendaftaranPelatihan::where('pelatihan_id',$pelatihan->id)
                ->where('status', '!=', 'batal')
                ->count();

            if ($jumlahTerdaftar >=$pelatihan->kuota) {
                return back()->with('error', 'Maaf, kuota peserta untuk pelatihan ini sudah penuh.');
            }
        }

        $validated =$request->validate([
            'motivasi' => ['nullable', 'string', 'max:1000'],
        ]);

        PendaftaranPelatihan::create([
            'pelamar_id' => $pelamar->id,
            'pelatihan_id' => $pelatihan->id,
            'motivasi' => $validated['motivasi'] ?? null,
            'status' => 'terdaftar',
        ]);

        return redirect()
            ->route('pelatihan.show', $pelatihan)
            ->with('success', 'Pendaftaran pelatihan berhasil! Pantau status kepesertaan Anda di Dashboard Pencari Kerja.');
    }
}