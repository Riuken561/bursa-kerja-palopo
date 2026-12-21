<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminPelamarController extends Controller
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

    // Daftar pilihan pendidikan terakhir
    private const PENDIDIKAN_OPTIONS = [
        'SD / Sederajat',
        'SMP / Sederajat',
        'SMA / SMK / Sederajat',
        'D1 / D2 / D3',
        'D4 / S1',
        'S2 / S3',
    ];

    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar seluruh pelamar dari MySQL
    public function index()
    {
        $this->cekAdmin();

        $pelamars = Pelamar::latest()->get();

        return view('admin.pelamar.index', compact('pelamars'));
    }

    // Menampilkan form tambah data pelamar
    public function create()
    {
        $this->cekAdmin();

        $kecamatans = self::KECAMATAN_PALOPO;
        $pendidikans = self::PENDIDIKAN_OPTIONS;

        return view('admin.pelamar.create', compact('kecamatans', 'pendidikans'));
    }

    // Menyimpan data pelamar baru ke MySQL
    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:20', 'unique:pelamars,nik'],
            'email' => ['required', 'email', 'max:255', 'unique:pelamars,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['nullable', 'string'],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'keahlian' => ['nullable', 'string'],
            'status' => ['required', 'in:mencari_kerja,sudah_bekerja'],
        ], [
            'nik.unique' => 'NIK tersebut sudah terdaftar pada data pelamar lain.',
            'email.unique' => 'Email tersebut sudah terdaftar pada data pelamar lain.',
        ]);

        Pelamar::create($validated);

        return redirect()
            ->route('admin.pelamar.index')
            ->with('success', 'Data pelamar berhasil ditambahkan.');
    }

    // Menampilkan detail lengkap satu pelamar
    public function show(Pelamar $pelamar)
    {
        $this->cekAdmin();

        return view('admin.pelamar.show', compact('pelamar'));
    }

    // Menampilkan form edit data pelamar
    public function edit(Pelamar $pelamar)
    {
        $this->cekAdmin();

        $kecamatans = self::KECAMATAN_PALOPO;
        $pendidikans = self::PENDIDIKAN_OPTIONS;

        return view('admin.pelamar.edit', compact('pelamar', 'kecamatans', 'pendidikans'));
    }

    // Memperbarui data pelamar di MySQL
    public function update(Request $request, Pelamar $pelamar)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('pelamars', 'nik')->ignore($pelamar->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pelamars', 'email')->ignore($pelamar->id),
            ],
            'no_hp' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['nullable', 'string'],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'keahlian' => ['nullable', 'string'],
            'status' => ['required', 'in:mencari_kerja,sudah_bekerja'],
        ], [
            'nik.unique' => 'NIK tersebut sudah terdaftar pada data pelamar lain.',
            'email.unique' => 'Email tersebut sudah terdaftar pada data pelamar lain.',
        ]);

        $pelamar->update($validated);

        return redirect()
            ->route('admin.pelamar.index')
            ->with('success', 'Data pelamar berhasil diperbarui.');
    }

    // Menghapus data pelamar dari MySQL
    public function destroy(Pelamar $pelamar)
    {
        $this->cekAdmin();

        $pelamar->delete();

        return redirect()
            ->route('admin.pelamar.index')
            ->with('success', 'Data pelamar berhasil dihapus.');
    }
}