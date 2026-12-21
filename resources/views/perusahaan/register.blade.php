<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Perusahaan | Bursa Kerja Palopo</title>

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
            background: white;
            padding: 18px 5%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #155eef;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: #344054;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #155eef;
        }

        .container {
            max-width: 820px;
            margin: 35px auto 50px;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        .card h1 {
            color: #172b4d;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #667085;
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .section-label {
            font-size: 15px;
            font-weight: bold;
            color: #155eef;
            padding-bottom: 8px;
            margin: 22px 0 16px;
            border-bottom: 1px solid #e5e7eb;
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

        .alert-error ul {
            margin-left: 18px;
            margin-top: 6px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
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

        input, select, textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #155eef;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            background: #155eef;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: #1049bd;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #667085;
        }

        .footer-link a {
            color: #155eef;
            font-weight: bold;
            text-decoration: none;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="/" class="brand">BURSA KERJA PALOPO</a>

    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="{{ route('lowongan.index') }}">Lowongan</a>
        <a href="{{ route('pelatihan.index') }}">Pelatihan</a>
        <a href="{{ route('perusahaan.login') }}">Masuk Perusahaan</a>
    </div>
</header>

<main class="container">
    <div class="card">
        <h1>Pendaftaran Akun Perusahaan</h1>
        <p class="subtitle">
            Daftarkan perusahaan Anda untuk mempublikasikan lowongan kerja di Kota Palopo.
            Setelah mendaftar, akun akan diverifikasi terlebih dahulu oleh Administrator.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan input:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perusahaan.register.process') }}" method="POST">
            @csrf

            <div class="section-label">1. Informasi Akun Login</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Nama Penanggung Jawab / HRD *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Perusahaan *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="Contoh: hrd@perusahaan.com" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password (Min. 6 Karakter) *</label>
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ulangi password" required>
                </div>
            </div>

            <div class="section-label">2. Profil Perusahaan</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_perusahaan">Nama Perusahaan / Usaha *</label>
                    <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                           placeholder="Contoh: PT Palopo Digital Nusantara" required>
                </div>

                <div class="form-group">
                    <label for="bidang_usaha">Bidang Usaha *</label>
                    <input type="text" id="bidang_usaha" name="bidang_usaha" value="{{ old('bidang_usaha') }}"
                           placeholder="Contoh: Teknologi Informasi / Retail / Kuliner" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nib">NIB / Nomor Legalitas (Opsional)</label>
                    <input type="text" id="nib" name="nib" value="{{ old('nib') }}" maxlength="50"
                           placeholder="Contoh: 1234567890123">
                </div>

                <div class="form-group">
                    <label for="no_telepon">Nomor Telepon / WhatsApp *</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" maxlength="20"
                           placeholder="Contoh: 085212345678" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kecamatan">Kecamatan (Kota Palopo) *</label>
                    <select id="kecamatan" name="kecamatan" required>
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach ($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan }}" {{ old('kecamatan') === $kecamatan ? 'selected' : '' }}>
                                {{ $kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="website">Website (Opsional)</label>
                    <input type="text" id="website" name="website" value="{{ old('website') }}"
                           placeholder="Contoh: https://perusahaan.com">
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap Perusahaan *</label>
                <textarea id="alamat" name="alamat" required
                          placeholder="Contoh: Jl. Andi Djemma No. 15, Kota Palopo">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Singkat Perusahaan (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi"
                          placeholder="Ceritakan secara singkat profil perusahaan Anda...">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Daftar Sebagai Perusahaan</button>
        </form>

        <div class="footer-link">
            Sudah memiliki akun perusahaan? <a href="{{ route('perusahaan.login') }}">Masuk di sini</a>
        </div>
    </div>
</main>

</body>
</html>