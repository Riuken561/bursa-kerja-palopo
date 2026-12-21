<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pelatihan->nama_pelatihan }} - Bursa Kerja Palopo</title>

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

        .detail-card, .register-card {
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

        .organizer {
            font-size: 17px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 18px;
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

        .badge-biaya {
            background: #dcfce7;
            color: #166534;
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

        .desc-section h2, .register-card h2 {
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

        .info-box.red {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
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

        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            min-height: 100px;
            resize: vertical;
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
        <a href="{{ route('pelatihan.index') }}" class="back-link">&larr; Kembali ke Daftar Pelatihan</a>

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

        <article class="detail-card">
            <h1>{{ $pelatihan->nama_pelatihan }}</h1>
            <p class="organizer">{{ $pelatihan->penyelenggara }}</p>

            <div class="badge-group">
                <span class="badge">{{ $pelatihan->metode }}</span>
                <span class="badge badge-biaya">{{ $pelatihan->biaya ?: 'Gratis' }}</span>

                @if ($pelatihan->kategoriPekerjaan)
                    <span class="badge badge-category">{{ $pelatihan->kategoriPekerjaan->nama_kategori }}</span>
                @endif
            </div>

            <div class="meta-grid">
                <div class="meta-item">
                    <span>Kategori Bidang</span>
                    <strong>{{ $pelatihan->kategoriPekerjaan->nama_kategori ?? 'Umum' }}</strong>
                </div>
                <div class="meta-item">
                    <span>Lokasi</span>
                    <strong>{{ $pelatihan->lokasi }}</strong>
                </div>
                <div class="meta-item">
                    <span>Jadwal Pelaksanaan</span>
                    <strong>
                        @if ($pelatihan->tanggal_mulai || $pelatihan->tanggal_selesai)
                            {{ $pelatihan->tanggal_mulai ? $pelatihan->tanggal_mulai->format('d-m-Y') : '?' }}
                            s/d
                            {{ $pelatihan->tanggal_selesai ? $pelatihan->tanggal_selesai->format('d-m-Y') : '?' }}
                        @else
                            Akan diumumkan
                        @endif
                    </strong>
                </div>
                <div class="meta-item">
                    <span>Biaya</span>
                    <strong>{{ $pelatihan->biaya ?: 'Gratis' }}</strong>
                </div>
                <div class="meta-item">
                    <span>Kuota Peserta</span>
                    <strong>
                        @if ($pelatihan->kuota)
                            {{ $jumlahPeserta }} / {{ $pelatihan->kuota }} peserta terdaftar
                        @else
                            {{ $jumlahPeserta }} peserta (Kuota tidak dibatasi)
                        @endif
                    </strong>
                </div>
            </div>

            <div class="desc-section">
                <h2>Deskripsi &amp; Materi Pelatihan</h2>
                <div class="desc-content">
                    @if ($pelatihan->deskripsi)
                        {!! nl2br(e($pelatihan->deskripsi)) !!}
                    @else
                        Belum ada rincian tambahan untuk program pelatihan ini.
                    @endif
                </div>
            </div>
        </article>

        <!-- PANEL PENDAFTARAN PELATIHAN -->
        <section class="register-card">
            <h2>Pendaftaran Program Pelatihan</h2>

            @if (Auth::check() && Auth::user()->role === 'pelamar')
                @if ($pendaftaranSaya)
                    <div class="info-box green">
                        <strong>Anda sudah terdaftar pada pelatihan ini</strong> pada
                        {{ $pendaftaranSaya->created_at->format('d-m-Y H:i') }}.<br>
                        Status kepesertaan: <strong>{{ ucfirst($pendaftaranSaya->status) }}</strong>.
                    </div>

                    <a href="{{ route('pelamar.dashboard') }}" class="btn btn-primary">Lihat Riwayat di Dashboard</a>
                @elseif ($kuotaPenuh)
                    <div class="info-box red">
                        Maaf, kuota peserta untuk pelatihan ini sudah terpenuhi ({{ $jumlahPeserta }} / {{ $pelatihan->kuota }}).
                    </div>
                @else
                    <div class="info-box">
                        Mendaftar sebagai: <strong>{{ Auth::user()->pelamar->nama_lengkap }}</strong>
                        ({{ Auth::user()->pelamar->email }} &bull; HP: {{ Auth::user()->pelamar->no_hp }}).
                    </div>

                    <form action="{{ route('pelamar.pelatihan.daftar', $pelatihan) }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="motivasi">Tujuan / Motivasi Mengikuti Pelatihan (Opsional)</label>
                            <textarea id="motivasi" name="motivasi"
                                      placeholder="Tuliskan alasan Anda mengikuti pelatihan ini dan keterampilan yang ingin ditingkatkan...">{{ old('motivasi') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Daftar Pelatihan Sekarang</button>
                    </form>
                @endif
            @elseif (Auth::check())
                <div class="info-box">
                    Anda sedang masuk sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong>.
                    Pendaftaran pelatihan keterampilan hanya tersedia untuk akun <strong>Pencari Kerja (Pelamar)</strong>.
                </div>
            @else
                <div class="info-box">
                    Tertarik mengikuti <strong>{{ $pelatihan->nama_pelatihan }}</strong>?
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