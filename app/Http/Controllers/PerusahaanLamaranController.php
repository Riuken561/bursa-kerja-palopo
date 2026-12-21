<?php

namespace App\Http\Controllers;

use App\Models\Lamaran;
use App\Models\Perusahaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerusahaanLamaranController extends Controller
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
                ->with('error', 'Akun perusahaan Anda belum terverifikasi oleh Administrator.');
        }

        return $perusahaan;
    }

    // Menampilkan daftar seluruh pelamar yang melamar pada lowongan milik perusahaan ini
    public function index(Request $request)
    {
        $perusahaan =$this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $lowonganId = $request->query('lowongan_id');$statusFilter = $request->query('status');$allowedStatus = ['dikirim', 'diproses', 'diterima', 'ditolak'];

        $baseQuery = Lamaran::whereHas('lowongan', function ($query) use ($perusahaan) {
            $query->where('perusahaan_id',$perusahaan->id);
        });

        $ringkasan = [
            'total' => (clone $baseQuery)->count(),
            'baru_diproses' => (clone $baseQuery)->whereIn('status', ['dikirim', 'diproses'])->count(),
            'diterima' => (clone $baseQuery)->where('status', 'diterima')->count(),
            'ditolak' => (clone $baseQuery)->where('status', 'ditolak')->count(),
        ];

        $query = (clone$baseQuery)
            ->with(['pelamar', 'lowongan'])
            ->latest();

        if ($lowonganId) {
            $query->where('lowongan_id',$lowonganId);
        }

        if (in_array($statusFilter,$allowedStatus, true)) {
            $query->where('status',$statusFilter);
        } else {
            $statusFilter = null;
        }

        $lamarans =$query->get();
        $lowongans =$perusahaan->lowongans()->orderBy('judul')->get();

        return view('perusahaan.lamaran.index', compact(
            'perusahaan',
            'lamarans',
            'lowongans',
            'ringkasan',
            'lowonganId',
            'statusFilter'
        ));
    }

    // Memperbarui status seleksi lamaran dan catatan dari perusahaan
    public function updateStatus(Request $request, Lamaran$lamaran)
    {
        $perusahaan =$this->getPerusahaanTerverifikasi();
        if ($perusahaan instanceof RedirectResponse) {
            return $perusahaan;
        }

        $lamaran->load('lowongan');

        if (!$lamaran->lowongan || (int) $lamaran->lowongan->perusahaan_id !== (int)$perusahaan->id) {
            abort(403, 'Anda tidak berhak memproses lamaran milik perusahaan lain.');
        }

        $validated =$request->validate([
            'status' => ['required', 'in:dikirim,diproses,diterima,ditolak'],
            'catatan_perusahaan' => ['nullable', 'string', 'max:1000'],
        ]);

        $lamaran->update([
            'status' => $validated['status'],
            'catatan_perusahaan' => $validated['catatan_perusahaan'] ?? null,
        ]);

        return back()->with('success', 'Status lamaran berhasil diperbarui menjadi ' . ucfirst($validated['status']) . '.');
    }
}