<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminKategoriController extends Controller
{
    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar semua kategori beserta jumlah lowongannya
    public function index()
    {
        $this->cekAdmin();

        $kategoris = KategoriPekerjaan::withCount('lowongans')
            ->latest()
            ->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        $this->cekAdmin();

        return view('admin.kategori.create');
    }

    // Menyimpan kategori baru ke MySQL
    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255', 'unique:kategori_pekerjaans,nama_kategori'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_kategori.unique' => 'Nama kategori tersebut sudah ada.',
        ]);

        KategoriPekerjaan::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori pekerjaan berhasil ditambahkan.');
    }

    // Menampilkan form edit kategori
    public function edit(KategoriPekerjaan $kategori)
    {
        $this->cekAdmin();

        return view('admin.kategori.edit', compact('kategori'));
    }

    // Memperbarui data kategori di MySQL
    public function update(Request $request, KategoriPekerjaan $kategori)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategori_pekerjaans', 'nama_kategori')->ignore($kategori->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_kategori.unique' => 'Nama kategori tersebut sudah ada.',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori pekerjaan berhasil diperbarui.');
    }

    // Menghapus kategori dari MySQL
    public function destroy(KategoriPekerjaan $kategori)
    {
        $this->cekAdmin();

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori pekerjaan berhasil dihapus.');
    }
}