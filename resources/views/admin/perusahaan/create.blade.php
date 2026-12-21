<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Perusahaan | Admin Bursa Kerja Palopo</title>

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
            max-width: 820px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .form-card h1 {
            color: #172b4d;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .form-card .subtitle {
            color: #667085;
            font-size: 14px;
            margin-bottom: 24px;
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

        .form-group {
            margin-bottom: 18px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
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

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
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

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        @media (max-width: 640px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>Bursa Kerja Palopo | Admin</h2>

    <div class="nav-right">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.perusahaan.index') }}" class="nav-link">Kelola Perusahaan</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="form-card">
        <h1>Tambah Data Perusahaan</h1>
        <p class="subtitle">Isi informasi perusahaan pemberi kerja di Kota Palopo.</p>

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

        <form action="{{ route('admin.perusahaan.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_perusahaan">Nama Perusahaan *</label>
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
                    <label for="nib">NIB / Nomor Legalitas</label>
                    <input type="text" id="nib" name="nib" value="{{ old('nib') }}"
                           placeholder="Contoh: 1234567890123" maxlength="50">
                </div>

                <div class="form-group">
                    <label for="email">Email Perusahaan *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="Contoh: hrd@perusahaan.com" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="no_telepon">Nomor Telepon / WhatsApp *</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}"
                           placeholder="Contoh: 085212345678" maxlength="20" required>
                </div>

                <div class="form-group">
                    <label for="website">Website (Opsional)</label>
                    <input type="text" id="website" name="website" value="{{ old('website') }}"
                           placeholder="Contoh: https://perusahaan.com">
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
                    <label for="status_verifikasi">Status Verifikasi *</label>
                    <select id="status_verifikasi" name="status_verifikasi" required>
                        <option value="menunggu" {{ old('status_verifikasi', 'menunggu') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="terverifikasi" {{ old('status_verifikasi') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="ditolak" {{ old('status_verifikasi') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap *</label>
                <textarea id="alamat" name="alamat" placeholder="Contoh: Jl. Jenderal Sudirman No. 45, Kota Palopo" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Perusahaan</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Profil singkat perusahaan...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="catatan_verifikasi">Catatan Verifikasi (Opsional)</label>
                <textarea id="catatan_verifikasi" name="catatan_verifikasi" placeholder="Contoh: Dokumen NIB valid / Menunggu kelengkapan alamat...">{{ old('catatan_verifikasi') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perusahaan</button>
                <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>