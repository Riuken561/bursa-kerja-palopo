<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPelatihanController extends Controller
{
    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar semua pelatihan beserta kategorinya
    public function index()
    {
        $this->cekAdmin();

        $pelatihans = Pelatihan::with('kategoriPekerjaan')
            ->latest()
            ->get();

        return view('admin.pelatihan.index', compact('pelatihans'));
    }

    // Menampilkan form tambah pelatihan
    public function create()
    {
        $this->cekAdmin();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('admin.pelatihan.create', compact('kategoris'));
    }

    // Menyimpan data pelatihan baru ke MySQL
    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'nama_pelatihan' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'metode' => ['required', 'in:Tatap Muka,Online,Hybrid'],
            'biaya' => ['nullable', 'string', 'max:255'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => $request->filled('tanggal_mulai')
                ? ['nullable', 'date', 'after_or_equal:tanggal_mulai']
                : ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:dibuka,ditutup'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        Pelatihan::create($validated);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Program pelatihan berhasil ditambahkan.');
    }

    // Menampilkan form edit pelatihan
    public function edit(Pelatihan $pelatihan)
    {
        $this->cekAdmin();

        $kategoris = KategoriPekerjaan::orderBy('nama_kategori')->get();

        return view('admin.pelatihan.edit', compact('pelatihan', 'kategoris'));
    }

    // Memperbarui data pelatihan di MySQL
    public function update(Request $request, Pelatihan $pelatihan)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'kategori_pekerjaan_id' => ['nullable', 'exists:kategori_pekerjaans,id'],
            'nama_pelatihan' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'metode' => ['required', 'in:Tatap Muka,Online,Hybrid'],
            'biaya' => ['nullable', 'string', 'max:255'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => $request->filled('tanggal_mulai')
                ? ['nullable', 'date', 'after_or_equal:tanggal_mulai']
                : ['nullable', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:dibuka,ditutup'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $pelatihan->update($validated);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Program pelatihan berhasil diperbarui.');
    }

    // Menghapus data pelatihan dari MySQL
    public function destroy(Pelatihan $pelatihan)
    {
        $this->cekAdmin();

        $pelatihan->delete();

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Program pelatihan berhasil dihapus.');
    }
}