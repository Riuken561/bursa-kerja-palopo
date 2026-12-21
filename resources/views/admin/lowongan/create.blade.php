<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lowongan | Admin Bursa Kerja Palopo</title>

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

        .helper-text {
            display: block;
            font-size: 12px;
            color: #667085;
            margin-top: 5px;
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
        <a href="{{ route('admin.lowongan.index') }}" class="nav-link">Kelola Lowongan</a>
        <a href="{{ route('admin.perusahaan.index') }}" class="nav-link">Kelola Perusahaan</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="form-card">
        <h1>Tambah Lowongan Pekerjaan</h1>
        <p class="subtitle">Isi formulir berikut untuk menyimpan lowongan baru ke database.</p>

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

        <form action="{{ route('admin.lowongan.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="judul">Judul Lowongan *</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                           placeholder="Contoh: Web Developer" required>
                </div>

                <div class="form-group">
                    <label for="kategori_pekerjaan_id">Kategori Pekerjaan</label>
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
                    <label for="perusahaan_id">Perusahaan Terverifikasi (Opsional)</label>
                    <select id="perusahaan_id" name="perusahaan_id">
                        <option value="">-- Input Manual (Tidak Terhubung) --</option>
                        @foreach ($perusahaans as $perusahaan)
                            <option value="{{ $perusahaan->id }}"
                                data-nama="{{ $perusahaan->nama_perusahaan }}"
                                data-kecamatan="{{ $perusahaan->kecamatan }}"
                                {{ old('perusahaan_id') == $perusahaan->id ? 'selected' : '' }}>
                                {{ $perusahaan->nama_perusahaan }} ({{ $perusahaan->kecamatan }})
                            </option>
                        @endforeach
                    </select>
                    <span class="helper-text">Hanya menampilkan perusahaan yang sudah diverifikasi Admin.</span>
                </div>

                <div class="form-group">
                    <label for="perusahaan">Nama Perusahaan *</label>
                    <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan') }}"
                           placeholder="Contoh: PT Teknologi Digital Palopo" required>
                    <span class="helper-text">Otomatis terisi jika memilih perusahaan terverifikasi di samping.</span>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="lokasi">Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', 'Kota Palopo') }}"
                           placeholder="Contoh: Kec. Wara, Kota Palopo" required>
                </div>

                <div class="form-group">
                    <label for="gaji">Kisaran Gaji</label>
                    <input type="text" id="gaji" name="gaji" value="{{ old('gaji') }}"
                           placeholder="Contoh: Rp3.000.000 - Rp5.000.000">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pendidikan">Pendidikan Minimal *</label>
                    <input type="text" id="pendidikan" name="pendidikan" value="{{ old('pendidikan') }}"
                           placeholder="Contoh: SMA / SMK / S1 Informatika" required>
                </div>

                <div class="form-group">
                    <label for="jenis_pekerjaan">Jenis Pekerjaan *</label>
                    <select id="jenis_pekerjaan" name="jenis_pekerjaan" required>
                        <option value="">-- Pilih Jenis Pekerjaan --</option>
                        <option value="Full Time" {{ old('jenis_pekerjaan') === 'Full Time' ? 'selected' : '' }}>Full Time</option>
                        <option value="Part Time" {{ old('jenis_pekerjaan') === 'Part Time' ? 'selected' : '' }}>Part Time</option>
                        <option value="Freelance" {{ old('jenis_pekerjaan') === 'Freelance' ? 'selected' : '' }}>Freelance</option>
                        <option value="Magang" {{ old('jenis_pekerjaan') === 'Magang' ? 'selected' : '' }}>Magang</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="batas_lamaran">Batas Lamaran</label>
                    <input type="date" id="batas_lamaran" name="batas_lamaran" value="{{ old('batas_lamaran') }}">
                </div>

                <div class="form-group">
                    <label for="status">Status Lowongan *</label>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="ditutup" {{ old('status') === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Pekerjaan</label>
                <textarea id="deskripsi" name="deskripsi"
                          placeholder="Tuliskan rincian tugas, kualifikasi, dan cara melamar...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Lowongan</button>
                <a href="{{ route('admin.lowongan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</main>

<script>
    const perusahaanSelect = document.getElementById('perusahaan_id');
    const perusahaanInput = document.getElementById('perusahaan');
    const lokasiInput = document.getElementById('lokasi');

    perusahaanSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const nama = selected.dataset.nama || '';
        const kecamatan = selected.dataset.kecamatan || '';

        if (nama) {
            perusahaanInput.value = nama;
            if (kecamatan) {
                lokasiInput.value = 'Kec. ' + kecamatan + ', Kota Palopo';
            }
        }
    });
</script>

</body>
</html>