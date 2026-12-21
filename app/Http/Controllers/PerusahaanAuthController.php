<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PerusahaanAuthController extends Controller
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

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->role === 'perusahaan') {
            return redirect()->route('perusahaan.dashboard');
        }

        $kecamatans = self::KECAMATAN_PALOPO;

        return view('perusahaan.register', compact('kecamatans'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:perusahaans,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'bidang_usaha' => ['required', 'string', 'max:255'],
            'nib' => ['nullable', 'string', 'max:50', 'unique:perusahaans,nib'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'max:255'],
            'kecamatan' => ['required', Rule::in(self::KECAMATAN_PALOPO)],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'nib.unique' => 'NIB tersebut sudah terdaftar pada perusahaan lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'perusahaan',
            ]);

            Perusahaan::create([
                'user_id' => $newUser->id,
                'nama_perusahaan' => $validated['nama_perusahaan'],
                'bidang_usaha' => $validated['bidang_usaha'],
                'nib' => $validated['nib'] ?? null,
                'email' => $validated['email'],
                'no_telepon' => $validated['no_telepon'],
                'website' => $validated['website'] ?? null,
                'kecamatan' => $validated['kecamatan'],
                'alamat' => $validated['alamat'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'status_verifikasi' => 'menunggu',
            ]);

            return $newUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('perusahaan.dashboard')
            ->with('success', 'Pendaftaran perusahaan berhasil! Akun Anda sedang menunggu verifikasi dari Administrator.');
    }

    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'perusahaan') {
            return redirect()->route('perusahaan.dashboard');
        }

        return view('perusahaan.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $attempt = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'perusahaan',
        ]);

        if ($attempt) {
            $request->session()->regenerate();

            return redirect()->route('perusahaan.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah, atau akun ini bukan akun Perusahaan.'])
            ->onlyInput('email');
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('perusahaan.login')
                ->withErrors(['email' => 'Silakan login terlebih dahulu sebagai Perusahaan.']);
        }

        if (Auth::user()->role !== 'perusahaan') {
            abort(403, 'Akses khusus untuk akun Perusahaan.');
        }

        $perusahaan = Auth::user()->perusahaan;

        if (!$perusahaan) {
            abort(404, 'Data profil perusahaan belum terhubung dengan akun ini.');
        }

        $totalLowongan = $perusahaan->lowongans()->count();
        $lowonganAktif = $perusahaan->lowongans()->where('status', 'aktif')->count();
        $lowonganDitutup = $perusahaan->lowongans()->where('status', 'ditutup')->count();
        $totalLamaranMasuk = Lamaran::whereHas('lowongan', function ($query) use ($perusahaan) {
            $query->where('perusahaan_id', $perusahaan->id);
        })->count();

        return view('perusahaan.dashboard', compact(
            'perusahaan',
            'totalLowongan',
            'lowonganAktif',
            'lowonganDitutup',
            'totalLamaranMasuk'
        ));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('perusahaan.login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}