<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelatihan | Admin Bursa Kerja Palopo</title>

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
            min-height: 120px;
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
        <a href="{{ route('admin.pelatihan.index') }}" class="nav-link">Kelola Pelatihan</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="form-card">
        <h1>Tambah Program Pelatihan</h1>
        <p class="subtitle">Isi formulir berikut untuk menyimpan program pelatihan baru ke database.</p>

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

        <form action="{{ route('admin.pelatihan.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_pelatihan">Nama Pelatihan *</label>
                    <input type="text" id="nama_pelatihan" name="nama_pelatihan" value="{{ old('nama_pelatihan') }}"
                           placeholder="Contoh: Pelatihan Web Development Dasar" required>
                </div>

                <div class="form-group">
                    <label for="kategori_pekerjaan_id">Kategori Bidang</label>
                    <select id="kategori_pekerjaan_id" name="kategori_pekerjaan_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_pekerjaan_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="penyelenggara">Penyelenggara *</label>
                    <input type="text" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara') }}"
                           placeholder="Contoh: BLK Kota Palopo / Disnaker" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', 'Kota Palopo') }}"
                           placeholder="Contoh: Kota Palopo / Zoom Meeting" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="metode">Metode Pelaksanaan *</label>
                    <select id="metode" name="metode" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Tatap Muka" {{ old('metode') === 'Tatap Muka' ? 'selected' : '' }}>Tatap Muka</option>
                        <option value="Online" {{ old('metode') === 'Online' ? 'selected' : '' }}>Online</option>
                        <option value="Hybrid" {{ old('metode') === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="biaya">Biaya Pelatihan</label>
                    <input type="text" id="biaya" name="biaya" value="{{ old('biaya', 'Gratis') }}"
                           placeholder="Contoh: Gratis atau Rp150.000">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kuota">Kuota Peserta</label>
                    <input type="number" id="kuota" name="kuota" min="1" value="{{ old('kuota') }}"
                           placeholder="Contoh: 30">
                </div>

                <div class="form-group">
                    <label for="status">Status Pendaftaran *</label>
                    <select id="status" name="status" required>
                        <option value="dibuka" {{ old('status', 'dibuka') === 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                        <option value="ditutup" {{ old('status') === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi &amp; Materi Pelatihan</label>
                <textarea id="deskripsi" name="deskripsi"
                          placeholder="Tuliskan materi, syarat peserta, fasilitas sertifikat, dan cara pendaftaran...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Pelatihan</button>
                <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>