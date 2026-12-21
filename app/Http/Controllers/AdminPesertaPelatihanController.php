<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use App\Models\PendaftaranPelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPesertaPelatihanController extends Controller
{
    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan daftar seluruh peserta pelatihan beserta filter program & status
    public function index(Request $request)
    {
        $this->cekAdmin();

        $pelatihanId = $request->query('pelatihan_id');
        $statusFilter = $request->query('status');
        $allowedStatus = ['terdaftar', 'diterima', 'selesai', 'batal'];

        $ringkasan = [
            'total' => PendaftaranPelatihan::count(),
            'terdaftar' => PendaftaranPelatihan::where('status', 'terdaftar')->count(),
            'diterima' => PendaftaranPelatihan::where('status', 'diterima')->count(),
            'selesai' => PendaftaranPelatihan::where('status', 'selesai')->count(),
            'batal' => PendaftaranPelatihan::where('status', 'batal')->count(),
        ];

        $query = PendaftaranPelatihan::with(['pelamar', 'pelatihan.kategoriPekerjaan'])
            ->latest();

        if ($pelatihanId) {
            $query->where('pelatihan_id', $pelatihanId);
        }

        if (in_array($statusFilter, $allowedStatus, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = null;
        }

        $pendaftarans = $query->get();
        $pelatihans = Pelatihan::orderBy('nama_pelatihan')->get();

        return view('admin.peserta-pelatihan.index', compact(
            'pendaftarans',
            'pelatihans',
            'ringkasan',
            'pelatihanId',
            'statusFilter'
        ));
    }

    // Memperbarui status kepesertaan pelatihan oleh Admin
    public function updateStatus(Request $request, PendaftaranPelatihan $pendaftaran)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'status' => ['required', 'in:terdaftar,diterima,selesai,batal'],
        ]);

        $pendaftaran->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status peserta pelatihan berhasil diperbarui menjadi ' . ucfirst($validated['status']) . '.');
    }
}