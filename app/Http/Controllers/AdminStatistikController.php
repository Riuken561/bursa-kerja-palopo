<?php

namespace App\Http\Controllers;

use App\Models\KategoriPekerjaan;
use App\Models\Lowongan;
use App\Models\Pelamar;
use App\Models\Pelatihan;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;

class AdminStatistikController extends Controller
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

    // Memastikan hanya akun dengan role admin yang bisa mengakses
    private function cekAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk Administrator.');
        }
    }

    // Menampilkan halaman statistik & pemetaan kebutuhan tenaga kerja Kota Palopo
    public function index()
    {
        $this->cekAdmin();

        $lowongansAll = Lowongan::select('jenis_pekerjaan', 'status')->get();$pelatihansAll = Pelatihan::select('status')->get();
        $pelamarsAll = Pelamar::select('kecamatan', 'pendidikan_terakhir', 'status')->get();$perusahaansAll = Perusahaan::select('id', 'kecamatan', 'status_verifikasi')
            ->withCount([
                'lowongans as lowongans_aktif_count' => function ($query) {$query->where('status', 'aktif');
                },
            ])
            ->get();

        // 1. Ringkasan angka utama
        $ringkasan = [
            'total_lowongan' => $lowongansAll->count(),
            'lowongan_aktif' => $lowongansAll->where('status', 'aktif')->count(),
            'lowongan_ditutup' => $lowongansAll->where('status', 'ditutup')->count(),
            'total_kategori' => KategoriPekerjaan::count(),
            'total_pelatihan' => $pelatihansAll->count(),
            'pelatihan_dibuka' => $pelatihansAll->where('status', 'dibuka')->count(),
            'total_pelamar' => $pelamarsAll->count(),
            'pelamar_mencari' => $pelamarsAll->where('status', 'mencari_kerja')->count(),
            'pelamar_bekerja' => $pelamarsAll->where('status', 'sudah_bekerja')->count(),
            'total_perusahaan' => $perusahaansAll->count(),
            'perusahaan_terverifikasi' => $perusahaansAll->where('status_verifikasi', 'terverifikasi')->count(),
            'perusahaan_menunggu' => $perusahaansAll->where('status_verifikasi', 'menunggu')->count(),
            'perusahaan_ditolak' => $perusahaansAll->where('status_verifikasi', 'ditolak')->count(),
        ];

        // 2. Pemetaan Kebutuhan Tenaga Kerja vs Pelatihan per Kategori
        $pemetaanKategori = KategoriPekerjaan::withCount([
            'lowongans',
            'lowongans as lowongans_aktif_count' => function ($query) {$query->where('status', 'aktif');
            },
            'pelatihans',
            'pelatihans as pelatihans_dibuka_count' => function ($query) {$query->where('status', 'dibuka');
            },
        ])->orderByDesc('lowongans_count')->get();

        // 3. Pemetaan Sebaran Wilayah pada 9 Kecamatan di Kota Palopo
        $pemetaanKecamatan = collect(self::KECAMATAN_PALOPO)->map(function ($kecamatan) use ($pelamarsAll,$perusahaansAll) {
            $pelamarKec =$pelamarsAll->where('kecamatan', $kecamatan);$perusahaanKec = $perusahaansAll->where('kecamatan',$kecamatan);

            return [
                'kecamatan' => $kecamatan,
                'total_pelamar' => $pelamarKec->count(),
                'pelamar_mencari' => $pelamarKec->where('status', 'mencari_kerja')->count(),
                'pelamar_bekerja' => $pelamarKec->where('status', 'sudah_bekerja')->count(),
                'total_perusahaan' => $perusahaanKec->count(),
                'perusahaan_terverifikasi' => $perusahaanKec->where('status_verifikasi', 'terverifikasi')->count(),
                'lowongan_aktif' => $perusahaanKec->sum('lowongans_aktif_count'),
            ];
        });

        // 4. Distribusi Jenis Pekerjaan
        $daftarJenis = ['Full Time', 'Part Time', 'Freelance', 'Magang'];
        $distribusiJenis = collect($daftarJenis)->map(function ($jenis) use ($lowongansAll) {
            return [
                'label' => $jenis,
                'total' => $lowongansAll->where('jenis_pekerjaan',$jenis)->count(),
                'aktif' => $lowongansAll->where('jenis_pekerjaan',$jenis)->where('status', 'aktif')->count(),
            ];
        });

        // 5. Distribusi Pendidikan Terakhir Pelamar
        $distribusiPendidikan =$pelamarsAll
            ->groupBy('pendidikan_terakhir')
            ->map(function ($items,$pendidikan) {
                return [
                    'pendidikan' => $pendidikan ?: 'Tidak Diketahui',
                    'total' => $items->count(),
                    'mencari' => $items->where('status', 'mencari_kerja')->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        return view('admin.statistik.index', compact(
            'ringkasan',
            'pemetaanKategori',
            'pemetaanKecamatan',
            'distribusiJenis',
            'distribusiPendidikan'
        ));
    }
}