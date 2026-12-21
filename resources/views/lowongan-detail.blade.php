<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lowongan->judul }} - Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1e293b;
            padding-top: 85px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .navbar {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #155eef;
        }

        .nav-links {
            display: flex;
            gap: 22px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a:hover {
            color: #155eef;
        }

        .nav-btn {
            background: #155eef;
            color: white !important;
            padding: 8px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            color: #155eef;
            font-weight: bold;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error ul {
            margin-left: 18px;
            margin-top: 6px;
        }

        .detail-card, .apply-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .detail-card h1 {
            color: #155eef;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .company {
            font-size: 17px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .badge-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .badge {
            display: inline-block;
            background: #eaf1ff;
            color: #155eef;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .badge-category {
            background: #f1f5f9;
            color: #334155;
        }

        .badge-verified {
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            background: #f8fafc;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .meta-item span {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .meta-item strong {
            font-size: 14px;
            color: #1e293b;
        }

        .desc-section h2, .apply-card h2 {
            font-size: 19px;
            margin-bottom: 12px;
            color: #172b4d;
        }

        .desc-content {
            color: #334155;
            line-height: 1.8;
            font-size: 15px;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 16px 18px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 18px;
        }

        .info-box.green {
            background: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .info-box.amber {
            background: #fef3c7;
            border-color: #fcd34d;
            color: #92400e;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #344054;
            margin-bottom: 6px;
        }

        input[type="file"], textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .helper-text {
            display: block;
            font-size: 12px;
            color: #667085;
            margin-top: 5px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #155eef;
            color: white;
        }

        .btn-primary:hover {
            background: #1049bd;
        }

        .btn-outline {
            border: 1px solid #155eef;
            color: #155eef;
            background: white;
        }

        footer {
            background: #102b55;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }
    </style>
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="/" class="brand">BURSA KERJA PALOPO</a>

            <div class="nav-links">
                <a href="/">Beranda</a>
                <a href="{{ route('lowongan.index') }}">Lowongan</a>
                <a href="{{ route('pelatihan.index') }}">Pelatihan</a>

                @if (Auth::check() && Auth::user()->role === 'pelamar')
                    <a href="{{ route('pelamar.dashboard') }}" class="nav-btn">Dashboard Pelamar</a>
                @elseif (Auth::check() && Auth::user()->role === 'perusahaan')
                    <a href="{{ route('perusahaan.dashboard') }}" class="nav-btn">Dashboard Perusahaan</a>
                @elseif (Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-btn">Dashboard Admin</a>
                @else
                    <a href="{{ route('pelamar.login') }}" class="nav-btn">Masuk Pelamar</a>
                @endif
            </div>
        </nav>
    </header>

    <main class="container">
        <a href="{{ route('lowongan.index') }}" class="back-link">&larr; Kembali ke Daftar Lowongan</a>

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

        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <article class="detail-card">
            <h1>{{ $lowongan->judul }}</h1>
            <p class="company">
                {{ $lowongan->perusahaan }}
                @if ($lowongan->profilPerusahaan && $lowongan->profilPerusahaan->status_verifikasi === 'terverifikasi')
                    <span class="badge-verified">Perusahaan Terverifikasi</span>
                @endif
            </p>

            <div class="badge-group">
                <span class="badge">{{ $lowongan->jenis_pekerjaan }}</span>

                @if ($lowongan->kategoriPekerjaan)
                    <span class="badge badge-category">{{ $lowongan->kategoriPekerjaan->nama_kategori }}</span>
                @endif
            </div>

            <div class="meta-grid">
                <div class="meta-item">
                    <span>Kategori Pekerjaan</span>
                    <strong>{{ $lowongan->kategoriPekerjaan->nama_kategori ?? 'Umum' }}</strong>
                </div>
                <div class="meta-item">
                    <span>Lokasi</span>
                    <strong>{{ $lowongan->lokasi }}</strong>
                </div>
                <div class="meta-item">
                    <span>Kisaran Gaji</span>
                    <strong>{{ $lowongan->gaji ?: 'Kompetitif' }}</strong>
                </div>
                <div class="meta-item">
                    <span>Pendidikan Minimal</span>
                    <strong>{{ $lowongan->pendidikan }}</strong>
                </div>
                <div class="meta-item">
                    <span>Batas Lamaran</span>
                    <strong>{{ $lowongan->batas_lamaran ? $lowongan->batas_lamaran->format('d-m-Y') : 'Tidak dibatasi' }}</strong>
                </div>
            </div>

            <div class="desc-section">
                <h2>Deskripsi &amp; Kualifikasi Pekerjaan</h2>
                <div class="desc-content">
                    @if ($lowongan->deskripsi)
                        {!! nl2br(e($lowongan->deskripsi)) !!}
                    @else
                        Belum ada deskripsi tambahan untuk lowongan ini.
                    @endif
                </div>
            </div>
        </article>

        <!-- PANEL LAMAR PEKERJAAN -->
        <section class="apply-card">
            <h2>Lamar Pekerjaan Ini</h2>

            @if (Auth::check() && Auth::user()->role === 'pelamar')
                @if ($lamaranSaya)
                    <div class="info-box green">
                        <strong>Anda sudah mengirim lamaran untuk lowongan ini</strong> pada
                        {{ $lamaranSaya->created_at->format('d-m-Y H:i') }}.<br>
                        Status saat ini: <strong>{{ ucfirst($lamaranSaya->status) }}</strong>.
                        @if ($lamaranSaya->catatan_perusahaan)
                            <br>Catatan perusahaan: {{ $lamaranSaya->catatan_perusahaan }}
                        @endif
                    </div>

                    <a href="{{ route('pelamar.dashboard') }}" class="btn btn-primary">Lihat Riwayat di Dashboard</a>
                @elseif ($sudahLewatBatas)
                    <div class="info-box amber">
                        Maaf, batas waktu lamaran untuk lowongan ini ({{ $lowongan->batas_lamaran->format('d-m-Y') }}) telah berakhir.
                    </div>
                @else
                    <div class="info-box">
                        Melamar sebagai: <strong>{{ Auth::user()->pelamar->nama_lengkap }}</strong>
                        ({{ Auth::user()->pelamar->email }} &bull; HP: {{ Auth::user()->pelamar->no_hp }}).<br>
                        Biodata dan keahlian dari profil Anda akan otomatis diteruskan ke perusahaan.
                    </div>

                    <form action="{{ route('pelamar.lowongan.lamar', $lowongan) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="file_cv">Upload CV / Daftar Riwayat Hidup (PDF, Maks. 2 MB)</label>
                            <input type="file" id="file_cv" name="file_cv" accept=".pdf,application/pdf">
                            <span class="helper-text">Opsional namun sangat disarankan agar perusahaan dapat meninjau pengalaman Anda.</span>
                        </div>

                        <div class="form-group">
                            <label for="pesan_lamaran">Pesan Singkat / Surat Lamaran</label>
                            <textarea id="pesan_lamaran" name="pesan_lamaran"
                                      placeholder="Perkenalkan diri Anda singkat dan jelaskan mengapa Anda cocok untuk posisi ini...">{{ old('pesan_lamaran') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Lamaran Sekarang</button>
                    </form>
                @endif
            @elseif (Auth::check())
                <div class="info-box">
                    Anda sedang masuk sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong>.
                    Pengiriman lamaran pekerjaan hanya tersedia untuk akun <strong>Pencari Kerja (Pelamar)</strong>.
                </div>
            @else
                <div class="info-box">
                    Ingin melamar posisi <strong>{{ $lowongan->judul }}</strong>?
                    Silakan masuk atau buat akun Pencari Kerja terlebih dahulu.
                </div>

                <div class="btn-group">
                    <a href="{{ route('pelamar.login') }}" class="btn btn-primary">Masuk Pencari Kerja</a>
                    <a href="{{ route('pelamar.register') }}" class="btn btn-outline">Daftar Akun Baru</a>
                </div>
            @endif
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Bursa Kerja Palopo. Semua Hak Dilindungi.</p>
    </footer>

</body>
</html>