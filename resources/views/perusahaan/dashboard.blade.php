<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perusahaan | Bursa Kerja Palopo</title>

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
            max-width: 1180px;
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

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .status-banner {
            padding: 18px 22px;
            border-radius: 10px;
            margin-bottom: 24px;
            border: 1px solid transparent;
        }

        .status-banner h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .status-banner p {
            font-size: 14px;
            line-height: 1.5;
        }

        .status-menunggu {
            background: #fef3c7;
            border-color: #fcd34d;
            color: #92400e;
        }

        .status-terverifikasi {
            background: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .status-ditolak {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .kpi-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            border-top: 4px solid #155eef;
        }

        .kpi-card.green { border-top-color: #16a34a; }
        .kpi-card.amber { border-top-color: #f59e0b; }
        .kpi-card.gray { border-top-color: #64748b; }

        .kpi-card span {
            display: block;
            font-size: 13px;
            color: #667085;
            margin-bottom: 8px;
        }

        .kpi-card strong {
            font-size: 30px;
            color: #172b4d;
        }

        .kpi-link {
            display: inline-block;
            margin-top: 10px;
            font-size: 13px;
            font-weight: bold;
            color: #155eef;
            text-decoration: none;
        }

        .profile-card {
            background: white;
            padding: 26px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .profile-card h2 {
            color: #172b4d;
            font-size: 19px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .info-item {
            background: #f8fafc;
            padding: 14px 16px;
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

        .catatan-box {
            margin-top: 10px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 6px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>Portal Perusahaan | Bursa Kerja Palopo</h2>

    <div class="nav-right">
        @if ($perusahaan->status_verifikasi === 'terverifikasi')
            <a href="{{ route('perusahaan.lowongan.index') }}" class="nav-link">Kelola Lowongan Saya</a>
            <a href="{{ route('perusahaan.lamaran.index') }}" class="nav-link">Pelamar Masuk ({{ $totalLamaranMasuk }})</a>
        @endif
        <a href="{{ route('lowongan.index') }}" class="nav-link">Lihat Bursa Lowongan</a>

        <form action="{{ route('perusahaan.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="welcome">
        <div>
            <h1>Selamat Datang, {{ $perusahaan->nama_perusahaan }}!</h1>
            <p>Penanggung Jawab: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
        </div>

        @if ($perusahaan->status_verifikasi === 'terverifikasi')
            <div class="quick-actions">
                <a href="{{ route('perusahaan.lamaran.index') }}" class="btn btn-outline">Pelamar Masuk ({{ $totalLamaranMasuk }})</a>
                <a href="{{ route('perusahaan.lowongan.index') }}" class="btn btn-outline">Kelola Lowongan</a>
                <a href="{{ route('perusahaan.lowongan.create') }}" class="btn btn-primary">+ Pasang Lowongan Baru</a>
            </div>
        @endif
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($perusahaan->status_verifikasi === 'terverifikasi')
        <div class="status-banner status-terverifikasi">
            <h3>Status Akun: Terverifikasi</h3>
            <p>
                Perusahaan Anda telah diverifikasi oleh Administrator pada
                <strong>{{ $perusahaan->verified_at ? $perusahaan->verified_at->format('d-m-Y H:i') : '-' }}</strong>.
                Anda telah memenuhi syarat untuk mempublikasikan lowongan dan menyeleksi pelamar.
            </p>
            @if ($perusahaan->catatan_verifikasi)
                <div class="catatan-box">
                    <strong>Catatan Admin:</strong> {{ $perusahaan->catatan_verifikasi }}
                </div>
            @endif
        </div>
    @elseif ($perusahaan->status_verifikasi === 'ditolak')
        <div class="status-banner status-ditolak">
            <h3>Status Akun: Verifikasi Ditolak</h3>
            <p>
                Pengajuan verifikasi perusahaan Anda ditolak oleh Administrator sehingga belum dapat mempublikasikan lowongan.
                Silakan hubungi Administrator Bursa Kerja Palopo untuk informasi lebih lanjut.
            </p>
            @if ($perusahaan->catatan_verifikasi)
                <div class="catatan-box">
                    <strong>Alasan / Catatan Admin:</strong> {{ $perusahaan->catatan_verifikasi }}
                </div>
            @endif
        </div>
    @else
        <div class="status-banner status-menunggu">
            <h3>Status Akun: Menunggu Verifikasi Administrator</h3>
            <p>
                Pendaftaran Anda telah diterima. Fitur tambah lowongan kerja akan otomatis aktif setelah Administrator
                memverifikasi data perusahaan Anda.
            </p>
        </div>
    @endif

    <section class="kpi-grid">
        <div class="kpi-card">
            <span>Total Lowongan Anda</span>
            <strong>{{ $totalLowongan }}</strong>
        </div>

        <div class="kpi-card green">
            <span>Lowongan Aktif</span>
            <strong>{{ $lowonganAktif }}</strong>
        </div>

        <div class="kpi-card amber">
            <span>Total Pelamar Masuk</span>
            <strong>{{ $totalLamaranMasuk }}</strong>
            @if ($perusahaan->status_verifikasi === 'terverifikasi')
                <div>
                    <a href="{{ route('perusahaan.lamaran.index') }}" class="kpi-link">Buka Daftar Seleksi &rarr;</a>
                </div>
            @endif
        </div>

        <div class="kpi-card gray">
            <span>Lowongan Ditutup</span>
            <strong>{{ $lowonganDitutup }}</strong>
        </div>
    </section>

    <section class="profile-card">
        <h2>Ringkasan Profil Perusahaan</h2>

        <div class="info-grid">
            <div class="info-item">
                <span>Nama Perusahaan</span>
                <strong>{{ $perusahaan->nama_perusahaan }}</strong>
            </div>

            <div class="info-item">
                <span>Bidang Usaha</span>
                <strong>{{ $perusahaan->bidang_usaha }}</strong>
            </div>

            <div class="info-item">
                <span>NIB / Legalitas</span>
                <strong>{{ $perusahaan->nib ?: '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Nomor Telepon / WhatsApp</span>
                <strong>{{ $perusahaan->no_telepon }}</strong>
            </div>

            <div class="info-item">
                <span>Kecamatan</span>
                <strong>{{ $perusahaan->kecamatan }}, Kota Palopo</strong>
            </div>

            <div class="info-item">
                <span>Website</span>
                <strong>{{ $perusahaan->website ?: '-' }}</strong>
            </div>
        </div>
    </section>

</main>

</body>
</html>