<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Pencari Kerja | Bursa Kerja Palopo</title>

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

        .subtitle {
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 18px;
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

        input[disabled] {
            background: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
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
    <h2>Portal Pencari Kerja | Bursa Kerja Palopo</h2>

    <div class="nav-right">
        <a href="{{ route('pelamar.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('lowongan.index') }}" class="nav-link">Cari Lowongan</a>

        <form action="{{ route('pelamar.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="form-card">
        <h1>Perbarui Profil Pencari Kerja</h1>
        <p class="subtitle">Lengkapi biodata dan keahlian Anda agar perusahaan lebih mudah menilai profil Anda.</p>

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

        <form action="{{ route('pelamar.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                           value="{{ old('nama_lengkap', $pelamar->nama_lengkap) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Akun (Tetap)</label>
                    <input type="email" id="email" value="{{ $pelamar->email }}" disabled>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" maxlength="20"
                           value="{{ old('nik', $pelamar->nik) }}">
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP / WhatsApp *</label>
                    <input type="text" id="no_hp" name="no_hp" maxlength="20"
                           value="{{ old('no_hp', $pelamar->no_hp) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $pelamar->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $pelamar->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                           value="{{ old('tanggal_lahir', $pelamar->tanggal_lahir?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kecamatan">Kecamatan (Kota Palopo) *</label>
                    <select id="kecamatan" name="kecamatan" required>
                        @foreach ($kecamatans as $kecamatan)
                            <option value="{{ $kecamatan }}" {{ old('kecamatan', $pelamar->kecamatan) === $kecamatan ? 'selected' : '' }}>
                                {{ $kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="pendidikan_terakhir">Pendidikan Terakhir *</label>
                    <select id="pendidikan_terakhir" name="pendidikan_terakhir" required>
                        @foreach ($pendidikans as $pendidikan)
                            <option value="{{ $pendidikan }}" {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) === $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status Kerja Saat Ini *</label>
                <select id="status" name="status" required>
                    <option value="mencari_kerja" {{ old('status', $pelamar->status) === 'mencari_kerja' ? 'selected' : '' }}>Mencari Kerja</option>
                    <option value="sudah_bekerja" {{ old('status', $pelamar->status) === 'sudah_bekerja' ? 'selected' : '' }}>Sudah Bekerja</option>
                </select>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat">{{ old('alamat', $pelamar->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label for="keahlian">Keahlian / Keterampilan</label>
                <textarea id="keahlian" name="keahlian">{{ old('keahlian', $pelamar->keahlian) }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pelamar.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>