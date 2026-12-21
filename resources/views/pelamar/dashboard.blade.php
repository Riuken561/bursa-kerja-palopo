<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pencari Kerja | Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1e293b;
        }

        .navbar {
            background: #155eef;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 20px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 7px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .logout button {
            background: white;
            color: #155eef;
            border: none;
            padding: 9px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 35px 5%;
            max-width: 1200px;
            margin: auto;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 24px;
        }

        .welcome h1 {
            color: #172b4d;
            font-size: 26px;
            margin-bottom: 6px;
        }

        .welcome p {
            color: #667085;
            font-size: 14px;
        }

        .quick-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-primary {
            background: #155eef;
            color: white;
        }

        .btn-primary:hover {
            background: #1049bd;
        }

        .btn-outline {
            background: white;
            color: #155eef;
            border: 1px solid #155eef;
        }

        .btn-outline:hover {
            background: #eaf1ff;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .kpi-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            border-top: 4px solid #155eef;
        }

        .kpi-card.amber { border-top-color: #f59e0b; }
        .kpi-card.green { border-top-color: #16a34a; }
        .kpi-card.purple { border-top-color: #7c3aed; }

        .kpi-card span {
            display: block;
            font-size: 13px;
            color: #667085;
            margin-bottom: 8px;
        }

        .kpi-card strong {
            font-size: 28px;
            color: #172b4d;
        }

        .section-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .section-head h2 {
            color: #172b4d;
            font-size: 19px;
        }

        .section-head a {
            color: #155eef;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .info-item {
            background: #f8fafc;
            padding: 13px 15px;
            border-radius: 8px;
        }

        .info-item span {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-item strong {
            font-size: 14px;
            color: #1e293b;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #f8fafc;
            color: #344054;
            font-weight: bold;
        }

        .sub-text {
            display: block;
            color: #667085;
            font-size: 12px;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-blue { background: #eaf1ff; color: #155eef; }
        .badge-amber { background: #fef3c7; color: #92400e; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #f1f5f9; color: #475569; }

        .link-cv {
            color: #155eef;
            font-weight: bold;
            text-decoration: none;
            font-size: 13px;
        }

        .link-cv:hover {
            text-decoration: underline;
        }

        .empty-text {
            color: #667085;
            font-size: 14px;
            padding: 10px 0;
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>Portal Pencari Kerja | Bursa Kerja Palopo</h2>

    <div class="nav-right">
        <a href="{{ route('lowongan.index') }}" class="nav-link">Cari Lowongan</a>
        <a href="{{ route('pelatihan.index') }}" class="nav-link">Cari Pelatihan</a>
        <a href="{{ route('pelamar.profil.edit') }}" class="nav-link">Edit Profil</a>

        <form action="{{ route('pelamar.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="welcome">
        <div>
            <h1>Selamat Datang, {{ $pelamar->nama_lengkap }}!</h1>
            <p>
                Kecamatan {{ $pelamar->kecamatan }}, Kota Palopo &bull;
                Status: <strong>{{ $pelamar->status === 'mencari_kerja' ? 'Mencari Kerja' : 'Sudah Bekerja' }}</strong>
            </p>
        </div>

        <div class="quick-actions">
            <a href="{{ route('lowongan.index') }}" class="btn btn-primary">Jelajahi Lowongan</a>
            <a href="{{ route('pelatihan.index') }}" class="btn btn-outline">Ikuti Pelatihan</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- RINGKASAN -->
    <section class="kpi-grid">
        <div class="kpi-card">
            <span>Total Lamaran Dikirim</span>
            <strong>{{ $ringkasan['total_lamaran'] }}</strong>
        </div>

        <div class="kpi-card amber">
            <span>Menunggu / Diproses</span>
            <strong>{{ $ringkasan['lamaran_diproses'] }}</strong>
        </div>

        <div class="kpi-card green">
            <span>Lamaran Diterima</span>
            <strong>{{ $ringkasan['lamaran_diterima'] }}</strong>
        </div>

        <div class="kpi-card purple">
            <span>Pelatihan Diikuti</span>
            <strong>{{ $ringkasan['total_pelatihan'] }}</strong>
        </div>
    </section>

    <!-- RINGKASAN PROFIL -->
    <section class="section-card">
        <div class="section-head">
            <h2>Ringkasan Profil Saya</h2>
            <a href="{{ route('pelamar.profil.edit') }}">Perbarui Biodata &rarr;</a>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span>Email</span>
                <strong>{{ $pelamar->email }}</strong>
            </div>

            <div class="info-item">
                <span>Nomor HP / WhatsApp</span>
                <strong>{{ $pelamar->no_hp }}</strong>
            </div>

            <div class="info-item">
                <span>Pendidikan Terakhir</span>
                <strong>{{ $pelamar->pendidikan_terakhir }}</strong>
            </div>

            <div class="info-item">
                <span>Kecamatan</span>
                <strong>{{ $pelamar->kecamatan }}, Kota Palopo</strong>
            </div>

            <div class="info-item">
                <span>Keahlian</span>
                <strong>{{ $pelamar->keahlian ?: 'Belum diisi' }}</strong>
            </div>
        </div>
    </section>

    <!-- RIWAYAT LAMARAN KERJA -->
    <section class="section-card">
        <div class="section-head">
            <h2>Riwayat Lamaran Pekerjaan ({{ $lamarans->count() }})</h2>
            <a href="{{ route('lowongan.index') }}">Cari Lowongan Lain &rarr;</a>
        </div>

        @if ($lamarans->isEmpty())
            <p class="empty-text">
                Anda belum mengirim lamaran pekerjaan. Buka halaman <strong>Cari Lowongan</strong> untuk mulai melamar.
            </p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Lowongan &amp; Perusahaan</th>
                            <th>Tanggal Melamar</th>
                            <th>CV</th>
                            <th>Status</th>
                            <th>Catatan Perusahaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lamarans as $lamaran)
                            <tr>
                                <td>
                                    <strong>{{ $lamaran->lowongan->judul ?? 'Lowongan tidak tersedia' }}</strong>
                                    <span class="sub-text">{{ $lamaran->lowongan->perusahaan ?? '-' }}</span>
                                </td>
                                <td>{{ $lamaran->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if ($lamaran->file_cv)
                                        <a href="{{ asset('storage/' . $lamaran->file_cv) }}" target="_blank" class="link-cv">Lihat CV</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($lamaran->status === 'diterima')
                                        <span class="badge badge-green">Diterima</span>
                                    @elseif ($lamaran->status === 'ditolak')
                                        <span class="badge badge-red">Ditolak</span>
                                    @elseif ($lamaran->status === 'diproses')
                                        <span class="badge badge-amber">Diproses</span>
                                    @else
                                        <span class="badge badge-blue">Dikirim</span>
                                    @endif
                                </td>
                                <td>{{ $lamaran->catatan_perusahaan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- RIWAYAT PELATIHAN KETERAMPILAN -->
    <section class="section-card">
        <div class="section-head">
            <h2>Riwayat Pendaftaran Pelatihan ({{ $pendaftaranPelatihans->count() }})</h2>
            <a href="{{ route('pelatihan.index') }}">Lihat Program Pelatihan &rarr;</a>
        </div>

        @if ($pendaftaranPelatihans->isEmpty())
            <p class="empty-text">
                Anda belum terdaftar pada program pelatihan keterampilan. Buka halaman <strong>Cari Pelatihan</strong> untuk mendaftar.
            </p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Program Pelatihan</th>
                            <th>Jadwal</th>
                            <th>Metode</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftaranPelatihans as $daftar)
                            <tr>
                                <td>
                                    <strong>{{ $daftar->pelatihan->nama_pelatihan ?? 'Pelatihan tidak tersedia' }}</strong>
                                    <span class="sub-text">{{ $daftar->pelatihan->penyelenggara ?? '-' }}</span>
                                </td>
                                <td>
                                    @if ($daftar->pelatihan && ($daftar->pelatihan->tanggal_mulai || $daftar->pelatihan->tanggal_selesai))
                                        {{ $daftar->pelatihan->tanggal_mulai ? $daftar->pelatihan->tanggal_mulai->format('d-m-Y') : '?' }}
                                        s/d
                                        {{ $daftar->pelatihan->tanggal_selesai ? $daftar->pelatihan->tanggal_selesai->format('d-m-Y') : '?' }}
                                    @else
                                        Akan diumumkan
                                    @endif
                                </td>
                                <td>{{ $daftar->pelatihan->metode ?? '-' }}</td>
                                <td>{{ $daftar->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if ($daftar->status === 'diterima' || $daftar->status === 'selesai')
                                        <span class="badge badge-green">{{ ucfirst($daftar->status) }}</span>
                                    @elseif ($daftar->status === 'batal')
                                        <span class="badge badge-red">Batal</span>
                                    @else
                                        <span class="badge badge-blue">Terdaftar</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

</main>

</body>
</html>