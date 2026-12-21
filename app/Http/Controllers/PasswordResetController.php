<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Menampilkan form permintaan reset password
    public function showForgotForm(Request $request)
    {
        $role =$request->query('role', 'pelamar');

        return view('auth.lupa-password', compact('role'));
    }

    // Membuat token reset password & mengirim tautan
    public function sendResetLink(Request $request)
    {
        $validated =$request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tersebut tidak terdaftar di sistem Bursa Kerja Palopo.',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $validated['email']],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $validated['email'],
        ]);

        // Kirim email (jika MAIL_MAILER=log, otomatis tercatat di storage/logs/laravel.log)
        try {
            Mail::raw(
                "Halo,\n\nKami menerima permintaan reset password untuk akun Bursa Kerja Palopo Anda.\nKlik tautan berikut untuk membuat password baru (berlaku 60 menit):\n\n{$resetUrl}\n\nAbaikan email ini jika Anda tidak merasa meminta reset password.",
                function ($message) use ($validated) {
                    $message->to($validated['email'])
                        ->subject('Reset Password - Bursa Kerja Palopo');
                }
            );
        } catch (\Throwable $e) {
            // Tetap lanjut jika SMTP lokal belum dikonfigurasi
        }

        $redirect = back()->with('success', 'Tautan reset password berhasil dibuat dan berlaku selama 60 menit.');

        // Khusus mode lokal (Laragon), tampilkan tautan reset agar langsung bisa diuji tanpa SMTP
        if (app()->environment('local')) {
            $redirect->with('reset_link',$resetUrl);
        }

        return $redirect;
    }

    // Menampilkan form buat password baru
    public function showResetForm(Request $request, string$token)
    {
        $email =$request->query('email', '');

        return view('auth.reset-password', compact('token', 'email'));
    }

    // Memproses penyimpanan password baru ke tabel users
    public function resetPassword(Request $request)
    {
        $validated =$request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.exists' => 'Email tidak ditemukan.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (!$record || !Hash::check($validated['token'],$record->token)) {
            return back()
                ->withErrors(['email' => 'Tautan reset password tidak valid atau sudah digunakan.'])
                ->withInput($request->only('email'));
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

            return back()
                ->withErrors(['email' => 'Tautan reset password sudah kedaluwarsa. Silakan ajukan permintaan baru.'])
                ->withInput($request->only('email'));
        }

        $user = User::where('email',$validated['email'])->firstOrFail();

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        $loginRoute = match ($user->role) {
            'admin' => 'admin.login',
            'perusahaan' => 'perusahaan.login',
            default => 'pelamar.login',
        };

        return redirect()
            ->route($loginRoute)
            ->with('success', 'Password berhasil diperbarui! Silakan login menggunakan password baru Anda.');
    }
}