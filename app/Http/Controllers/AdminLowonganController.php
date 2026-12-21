<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLowonganController extends Controller
{
    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar semua lowongan beserta kategori dan profil perusahaannya
    public function index()
    {
        $this->cekAdmin();

        $lowongans = Lowongan::with(['kategoriPekerjaan', 'profilPerusahaan'])
            ->latest()
            ->get();

        return view('admin.lowongan.index', compact('lowongans'));
    }

    // Menampilkan form tambah lowongan beserta daftar kategori & perusahaan terverifikasi
    public function create()
    {
        $this->cekAdmin();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();
        $perusahaans = Perusahaan::where('status_verifikasi', 'terverifikasi')
            ->orderBy('nama_perusahaan')
            ->get();

        return view('admin.lowongan.create', compact('kategoris', 'perusahaans'));
    }

    // Menyimpan data lowongan baru ke MySQL
    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'judul' => ['required', 'string', 'max:255'],
            'perusahaan' => ['required_without:perusahaan_id', 'nullable', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gaji' => ['nullable', 'string', 'max:255'],
            'pendidikan' => ['required', 'string', 'max:255'],
            'jenis_pekerjaan' => ['required', 'in:Full Time,Part Time,Freelance,Magang'],
            'deskripsi' => ['nullable', 'string'],
            'batas_lamaran' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,ditutup'],
        ]);

        // Jika memilih perusahaan terdaftar, sinkronkan nama perusahaannya secara otomatis
        if (!empty($validated['perusahaan_id'])) {
            $perusahaanModel = Perusahaan::find($validated['perusahaan_id']);
            if ($perusahaanModel) {
                $validated['perusahaan'] = $perusahaanModel->nama_perusahaan;
            }
        }

        Lowongan::create($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil ditambahkan.');
    }

    // Menampilkan form edit lowongan beserta daftar kategori & perusahaan terverifikasi
    public function edit(Lowongan $lowongan)
    {
        $this->cekAdmin();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();
        $perusahaans = Perusahaan::where('status_verifikasi', 'terverifikasi')
            ->when($lowongan->perusahaan_id, function ($query, $id) {
                $query->orWhere('id', $id);
            })
            ->orderBy('nama_perusahaan')
            ->get();

        return view('admin.lowongan.edit', compact('lowongan', 'kategoris', 'perusahaans'));
    }

    // Memperbarui data lowongan di MySQL
    public function update(Request $request, Lowongan $lowongan)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'judul' => ['required', 'string', 'max:255'],
            'perusahaan' => ['required_without:perusahaan_id', 'nullable', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gaji' => ['nullable', 'string', 'max:255'],
            'pendidikan' => ['required', 'string', 'max:255'],
            'jenis_pekerjaan' => ['required', 'in:Full Time,Part Time,Freelance,Magang'],
            'deskripsi' => ['nullable', 'string'],
            'batas_lamaran' => ['nullable', 'date'],
            'status' => ['required', 'in:aktif,ditutup'],
        ]);

        if (!empty($validated['perusahaan_id'])) {
            $perusahaanModel = Perusahaan::find($validated['perusahaan_id']);
            if ($perusahaanModel) {
                $validated['perusahaan'] = $perusahaanModel->nama_perusahaan;
            }
        }

        $lowongan->update($validated);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil diperbarui.');
    }

    // Menghapus data lowongan dari MySQL
    public function destroy(Lowongan $lowongan)
    {
        $this->cekAdmin();

        $lowongan->delete();

        return redirect()
            ->route('admin.lowongan.index')
            ->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}