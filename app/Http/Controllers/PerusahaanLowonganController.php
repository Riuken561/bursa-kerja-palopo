<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerusahaanLowonganController extends Controller
{
    // Memastikan user login sebagai perusahaan dan sudah diverifikasi oleh Admin
    private function getPerusahaanTerverifikasi(): Perusahaan|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()
                ->route('perusahaan.login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu sebagai Perusahaan.']);
        }

        if (Auth::user()->role !== 'perusahaan') {
            abort(403, 'Akses khusus untuk akun Perusahaan.');
        }

        $perusahaan = Auth::user()->perusahaan;

        if (!$perusahaan) {
            abort(404, 'Data profil perusahaan belum terhubung dengan akun ini.');
        }

        if ($perusahaan->status_verifikasi !== 'terverifikasi') {
            return redirect()
                ->route('perusahaan.dashboard')
                ->with('error', 'Akun perusahaan Anda belum terverifikasi oleh Administrator sehingga belum dapat mengelola lowongan.');
        }

        return $perusahaan;
    }

    // Memastikan lowongan yang diakses benar-benar milik perusahaan yang sedang login
    private function cekPemilikLowongan(Lowongan $lowongan, Perusahaan $perusahaan): void
    {
        if ((int) $lowongan->perusahaan_id !== (int) $perusahaan->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah atau menghapus lowongan perusahaan lain.');
        }
    }

    // Menampilkan daftar lowongan milik perusahaan yang sedang login
    public function index()
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $lowongans = $perusahaan->lowongans()
            ->with('kategoriPekerjaan')
            ->latest()
            ->get();

        return view('perusahaan.lowongan.index', compact('perusahaan', 'lowongans'));
    }

    // Menampilkan form tambah lowongan oleh perusahaan
    public function create()
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('perusahaan.lowongan.create', compact('perusahaan', 'kategoris'));
    }

    // Menyimpan lowongan baru milik perusahaan ke tabel lowongans di MySQL
    public function store(Request $request)
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'judul' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gaji' => ['nullable', 'string', 'max:255'],
            'pendidikan' => ['required', 'string', 'max:255'],
            'jenis_pekerjaan' => ['required', 'in:Full Time,Part Time,Freelance,Magang'],
            'deskripsi' => ['nullable', 'string'],
            'batas_lamaran' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,ditutup'],
        ]);

        // Nama dan ID perusahaan diisi otomatis dari profil akun yang sedang login
        $validated['perusahaan_id'] = $perusahaan->id;
        $validated['perusahaan'] = $perusahaan->nama_perusahaan;

        Lowongan::create($validated);

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil dipublikasikan.');
    }

    // Menampilkan form edit lowongan milik perusahaan
    public function edit(Lowongan $lowongan)
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $this->cekPemilikLowongan($lowongan, $perusahaan);

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('perusahaan.lowongan.edit', compact('perusahaan', 'lowongan', 'kategoris'));
    }

    // Memperbarui data lowongan milik perusahaan di MySQL
    public function update(Request $request, Lowongan $lowongan)
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $this->cekPemilikLowongan($lowongan, $perusahaan);

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'judul' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gaji' => ['nullable', 'string', 'max:255'],
            'pendidikan' => ['required', 'string', 'max:255'],
            'jenis_pekerjaan' => ['required', 'in:Full Time,Part Time,Freelance,Magang'],
            'deskripsi' => ['nullable', 'string'],
            'batas_lamaran' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,ditutup'],
        ]);

        $validated['perusahaan_id'] = $perusahaan->id;
        $validated['perusahaan'] = $perusahaan->nama_perusahaan;

        $lowongan->update($validated);

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil diperbarui.');
    }

    // Menghapus lowongan milik perusahaan dari MySQL
    public function destroy(Lowongan $lowongan)
    {
        $perusahaan = $this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $this->cekPemilikLowongan($lowongan, $perusahaan);

        $lowongan->delete();

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}