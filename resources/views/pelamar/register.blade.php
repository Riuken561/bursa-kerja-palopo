<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pencari Kerja | Bursa Kerja Palopo</title>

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
            min-height: 90px;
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
            line-height: 1.7;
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
        <a href="{{ route('pelamar.login') }}">Masuk Pelamar</a>
    </div>
</header>

<main class="container">
    <div class="card">
        <h1>Pendaftaran Akun Pencari Kerja</h1>
        <p class="subtitle">
            Buat akun pencari kerja untuk melamar lowongan pekerjaan lokal dan mendaftar program pelatihan keterampilan di Kota Palopo.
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

        <form action="{{ route('pelamar.register.process') }}" method="POST">
            @csrf

            <div class="section-label">1. Informasi Akun Login</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                           placeholder="Contoh: Andi Pratama" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Aktif *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="Contoh: andi@email.com" required>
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

            <div class="section-label">2. Biodata &amp; Keterampilan</div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nik">NIK (Opsional)</label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="20"
                           placeholder="Contoh: 7373011205000001">
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP / WhatsApp *</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="20"
                           placeholder="Contoh: 085212345678" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}">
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
                    <label for="pendidikan_terakhir">Pendidikan Terakhir *</label>
                    <select id="pendidikan_terakhir" name="pendidikan_terakhir" required>
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach ($pendidikans as $pendidikan)
                            <option value="{{ $pendidikan }}" {{ old('pendidikan_terakhir') === $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat"
                          placeholder="Contoh: Jl. Andi Djemma No. 12, Kelurahan Tompotikka">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label for="keahlian">Keahlian / Keterampilan</label>
                <textarea id="keahlian" name="keahlian"
                          placeholder="Contoh: Microsoft Office, Pemrograman Web Laravel, Desain Grafis">{{ old('keahlian') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Daftar Sebagai Pencari Kerja</button>
        </form>

        <div class="footer-link">
            Sudah memiliki akun pencari kerja? <a href="{{ route('pelamar.login') }}">Masuk di sini</a><br>
            Ingin mendaftar sebagai pemberi kerja? <a href="{{ route('perusahaan.register') }}">Daftar Perusahaan</a>
        </div>
    </div>
</main>

</body>
</html>