<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminPerusahaanController extends Controller
{
    // Daftar 9 kecamatan resmi di Kota Palopo
    private const KECAMATAN_PALOPO = [
        'Bara',
        'Mungkajang',
        'Sendana',
        'Telluwanua',
        'Wara',
        'Wara Barat',
        'Wara Selatan',
        'Wara Timur',
        'Wara Utara',
    ];

    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar perusahaan beserta filter status verifikasi
    public function index(Request $request)
    {
        $this->cekAdmin();

        $statusFilter = $request->query('status');
        $allowedStatus = ['menunggu', 'terverifikasi', 'ditolak'];

        $query = Perusahaan::withCount('lowongans')->latest();

        if (in_array($statusFilter, $allowedStatus, true)) {
            $query->where('status_verifikasi', $statusFilter);
        } else {
            $statusFilter = null;
        }

        $perusahaans = $query->get();

        $ringkasan = [
            'total' => Perusahaan::count(),
            'menunggu' => Perusahaan::where('status_verifikasi', 'menunggu')->count(),
            'terverifikasi' => Perusahaan::where('status_verifikasi', 'terverifikasi')->count(),
            'ditolak' => Perusahaan::where('status_verifikasi', 'ditolak')->count(),
        ];

        return view('admin.perusahaan.index', compact('perusahaans', 'ringkasan', 'statusFilter'));
    }

    // Menampilkan form tambah data perusahaan
    public function create()
    {
        $this->cekAdmin();

        $kecamatans = self::KECAMATAN_PALOPO;

        return view('admin.perusahaan.create', compact('kecamatans'));
    }

    // Menyimpan data perusahaan baru ke MySQL
    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'bidang_usaha' => ['required', 'string', 'max:255'],
            'nib' => ['nullable', 'string', 'max:50', 'unique:perusahaans,nib'],
            'email' => ['required', 'email', 'max:255', 'unique:perusahaans,email'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'status_verifikasi' => ['required', 'in:menunggu,terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ], [
            'nib.unique' => 'NIB tersebut sudah terdaftar pada perusahaan lain.',
            'email.unique' => 'Email tersebut sudah terdaftar pada perusahaan lain.',
        ]);

        $validated['verified_at'] = $validated['status_verifikasi'] === 'terverifikasi'
            ? now()
            : null;

        Perusahaan::create($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan.');
    }

    // Menampilkan detail perusahaan sekaligus panel verifikasi
    public function show(Perusahaan $perusahaan)
    {
        $this->cekAdmin();

        $perusahaan->load(['lowongans.kategoriPekerjaan']);

        return view('admin.perusahaan.show', compact('perusahaan'));
    }

    // Menampilkan form edit data perusahaan
    public function edit(Perusahaan $perusahaan)
    {
        $this->cekAdmin();

        $kecamatans = self::KECAMATAN_PALOPO;

        return view('admin.perusahaan.edit', compact('perusahaan', 'kecamatans'));
    }

    // Memperbarui data perusahaan di MySQL
    public function update(Request $request, Perusahaan $perusahaan)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'bidang_usaha' => ['required', 'string', 'max:255'],
            'nib' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('perusahaans', 'nib')->ignore($perusahaan->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('perusahaans', 'email')->ignore($perusahaan->id),
            ],
            'no_telepon' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'status_verifikasi' => ['required', 'in:menunggu,terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ], [
            'nib.unique' => 'NIB tersebut sudah terdaftar pada perusahaan lain.',
            'email.unique' => 'Email tersebut sudah terdaftar pada perusahaan lain.',
        ]);

        if ($validated['status_verifikasi'] === 'terverifikasi') {
            $validated['verified_at'] = $perusahaan->verified_at ?? now();
        } else {
            $validated['verified_at'] = null;
        }

        $perusahaan->update($validated);

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    // Memproses verifikasi atau penolakan perusahaan oleh Admin
    public function verifikasi(Request $request, Perusahaan $perusahaan)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:menunggu,terverifikasi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        $perusahaan->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
            'verified_at' => $validated['status_verifikasi'] === 'terverifikasi' ? now() : null,
        ]);

        $pesan = match ($validated['status_verifikasi']) {
            'terverifikasi' => 'Perusahaan berhasil diverifikasi.',
            'ditolak' => 'Verifikasi perusahaan telah ditolak.',
            default => 'Status verifikasi perusahaan dikembalikan ke menunggu.',
        };

        return redirect()
            ->route('admin.perusahaan.show', $perusahaan)
            ->with('success', $pesan);
    }

    // Menghapus data perusahaan dari MySQL
    public function destroy(Perusahaan $perusahaan)
    {
        $this->cekAdmin();

        $perusahaan->delete();

        return redirect()
            ->route('admin.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil dihapus.');
    }
}