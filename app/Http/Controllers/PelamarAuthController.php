<?php

namespace App\Http\Controllers;

use App\Models\Pelamar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PelamarAuthController extends Controller
{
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

    private const PENDIDIKAN_OPTIONS = [
        'SD / Sederajat',
        'SMP / Sederajat',
        'SMA / SMK / Sederajat',
        'D1 / D2 / D3',
        'D4 / S1',
        'S2 / S3',
    ];

    // Memastikan user login sebagai pelamar dan memiliki profil di tabel pelamars
    private function getPelamarLogin(): Pelamar|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()
                ->route('pelamar.login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu sebagai Pencari Kerja.']);
        }

        if (Auth::user()->role !== 'pelamar') {
            abort(403, 'Akses khusus untuk akun Pencari Kerja (Pelamar).');
        }

        $pelamar = Auth::user()->pelamar;

        if (!$pelamar) {
            abort(404, 'Data profil pelamar belum terhubung dengan akun ini.');
        }

        return $pelamar;
    }

    // Menampilkan halaman pendaftaran pelamar
    public function showRegister()
    {
        if (Auth::check() && Auth::user()->role === 'pelamar') {
            return redirect()->route('pelamar.dashboard');
        }

        $kecamatans = self::KECAMATAN_PALOPO;
        $pendidikans = self::PENDIDIKAN_OPTIONS;

        return view('pelamar.register', compact('kecamatans', 'pendidikans'));
    }

    // Memproses pendaftaran akun dan biodata pelamar baru
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:pelamars,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'nik' => ['nullable', 'string', 'max:20', 'unique:pelamars,nik'],
            'no_hp' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['nullable', 'string'],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'keahlian' => ['nullable', 'string'],
        ], [
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'nik.unique' => 'NIK tersebut sudah terdaftar pada data pelamar lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'pelamar',
            ]);

            Pelamar::create([
                'user_id' => $newUser->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'nik' => $validated['nik'] ?? null,
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'kecamatan' => $validated['kecamatan'],
                'alamat' => $validated['alamat'] ?? null,
                'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                'keahlian' => $validated['keahlian'] ?? null,
                'status' => 'mencari_kerja',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('pelamar.dashboard')
            ->with('success', 'Pendaftaran berhasil! Sekarang Anda dapat melamar lowongan kerja dan mendaftar pelatihan keterampilan.');
    }

    // Menampilkan halaman login pelamar
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'pelamar') {
            return redirect()->route('pelamar.dashboard');
        }

        return view('pelamar.login');
    }

    // Memproses login pelamar
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $attempt = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'pelamar',
        ]);

        if ($attempt) {
            $request->session()->regenerate();

            return redirect()->route('pelamar.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah, atau akun ini bukan akun Pencari Kerja.'])
            ->onlyInput('email');
    }

    // Menampilkan dashboard pelamar beserta riwayat lamaran & pelatihan
    public function dashboard()
    {
        $pelamar = $this->getPelamarLogin();
        if ($pelamar instanceof RedirectResponse) {
            return $pelamar;
        }

        $lamarans = $pelamar->lamarans()
            ->with(['lowongan.kategoriPekerjaan'])
            ->latest()
            ->get();

        $pendaftaranPelatihans = $pelamar->pendaftaranPelatihans()
            ->with(['pelatihan.kategoriPekerjaan'])
            ->latest()
            ->get();

        $ringkasan = [
            'total_lamaran' => $lamarans->count(),
            'lamaran_diproses' => $lamarans->whereIn('status', ['dikirim', 'diproses'])->count(),
            'lamaran_diterima' => $lamarans->where('status', 'diterima')->count(),
            'total_pelatihan' => $pendaftaranPelatihans->count(),
        ];

        return view('pelamar.dashboard', compact(
            'pelamar',
            'lamarans',
            'pendaftaranPelatihans',
            'ringkasan'
        ));
    }

    // Menampilkan form edit profil pelamar
    public function editProfil()
    {
        $pelamar = $this->getPelamarLogin();
        if ($pelamar instanceof RedirectResponse) {
            return $pelamar;
        }

        $kecamatans = self::KECAMATAN_PALOPO;
        $pendidikans = self::PENDIDIKAN_OPTIONS;

        return view('pelamar.profil', compact('pelamar', 'kecamatans', 'pendidikans'));
    }

    // Menyimpan perubahan profil pelamar
    public function updateProfil(Request $request)
    {
        $pelamar = $this->getPelamarLogin();
        if ($pelamar instanceof RedirectResponse) {
            return $pelamar;
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('pelamars', 'nik')->ignore($pelamar->id),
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
        ]);

        DB::transaction(function () use ($pelamar, $validated) {
            $pelamar->update($validated);

            if ($pelamar->user) {
                $pelamar->user->update([
                    'name' => $validated['nama_lengkap'],
                ]);
            }
        });

        return redirect()
            ->route('pelamar.dashboard')
            ->with('success', 'Profil pencari kerja berhasil diperbarui.');
    }

    // Logout pelamar
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelamar.login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}