<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail &amp; Verifikasi Perusahaan | Admin Bursa Kerja Palopo</title>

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
            max-width: 920px;
            margin: 35px auto;
            padding: 0 20px;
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

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 22px;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-header h1 {
            color: #172b4d;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .detail-header p {
            color: #667085;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .badge-menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-terverifikasi {
            background: #dcfce7;
            color: #166534;
        }

        .badge-ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .info-item {
            background: #f8fafc;
            padding: 14px 16px;
            border-radius: 8px;
        }

        .info-item span,
        .info-full span {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-item strong {
            font-size: 14px;
            color: #1e293b;
        }

        .info-full {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 14px;
        }

        .info-full p {
            font-size: 14px;
            color: #1e293b;
            line-height: 1.6;
        }

        .section-title {
            font-size: 18px;
            color: #172b4d;
            margin-bottom: 14px;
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

        select, textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn {
            padding: 10px 18px;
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

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }

        th {
            background: #f8fafc;
            color: #344054;
        }

        .empty-text {
            color: #667085;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            .info-grid {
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

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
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

    <div class="card">
        <div class="detail-header">
            <div>
                <h1>{{ $perusahaan->nama_perusahaan }}</h1>
                <p>{{ $perusahaan->bidang_usaha }}</p>
            </div>

            @if ($perusahaan->status_verifikasi === 'terverifikasi')
                <span class="badge badge-terverifikasi">Terverifikasi</span>
            @elseif ($perusahaan->status_verifikasi === 'ditolak')
                <span class="badge badge-ditolak">Ditolak</span>
            @else
                <span class="badge badge-menunggu">Menunggu Verifikasi</span>
            @endif
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span>NIB / Legalitas</span>
                <strong>{{ $perusahaan->nib ?: '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Email</span>
                <strong>{{ $perusahaan->email }}</strong>
            </div>

            <div class="info-item">
                <span>Nomor Telepon</span>
                <strong>{{ $perusahaan->no_telepon }}</strong>
            </div>

            <div class="info-item">
                <span>Website</span>
                <strong>{{ $perusahaan->website ?: '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Kecamatan</span>
                <strong>{{ $perusahaan->kecamatan }}, Kota Palopo</strong>
            </div>

            <div class="info-item">
                <span>Waktu Diverifikasi</span>
                <strong>{{ $perusahaan->verified_at ? $perusahaan->verified_at->format('d-m-Y H:i') : 'Belum diverifikasi' }}</strong>
            </div>
        </div>

        <div class="info-full">
            <span>Alamat Lengkap</span>
            <p>{!! nl2br(e($perusahaan->alamat)) !!}</p>
        </div>

        <div class="info-full">
            <span>Deskripsi Perusahaan</span>
            <p>{!! $perusahaan->deskripsi ? nl2br(e($perusahaan->deskripsi)) : '-' !!}</p>
        </div>

        <div class="actions">
            <a href="{{ route('admin.perusahaan.edit', $perusahaan) }}" class="btn btn-warning">Edit Data</a>

            <form action="{{ route('admin.perusahaan.destroy', $perusahaan) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>

            <a href="{{ route('admin.perusahaan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Panel Verifikasi Perusahaan</h2>

        <form action="{{ route('admin.perusahaan.verifikasi', $perusahaan) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="status_verifikasi">Keputusan Verifikasi *</label>
                <select id="status_verifikasi" name="status_verifikasi" required>
                    <option value="menunggu" {{ old('status_verifikasi', $perusahaan->status_verifikasi) === 'menunggu' ? 'selected' : '' }}>
                        Menunggu Verifikasi
                    </option>
                    <option value="terverifikasi" {{ old('status_verifikasi', $perusahaan->status_verifikasi) === 'terverifikasi' ? 'selected' : '' }}>
                        Terverifikasi (Disetujui)
                    </option>
                    <option value="ditolak" {{ old('status_verifikasi', $perusahaan->status_verifikasi) === 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="catatan_verifikasi">Catatan Verifikasi</label>
                <textarea id="catatan_verifikasi" name="catatan_verifikasi"
                          placeholder="Tuliskan hasil pengecekan dokumen atau alasan penolakan...">{{ old('catatan_verifikasi', $perusahaan->catatan_verifikasi) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Status Verifikasi</button>
        </form>
    </div>

    <div class="card">
        <h2 class="section-title">Daftar Lowongan Terkait ({{ $perusahaan->lowongans->count() }})</h2>

        @if ($perusahaan->lowongans->isEmpty())
            <p class="empty-text">Belum ada lowongan pekerjaan yang terhubung dengan perusahaan ini.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Judul Lowongan</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perusahaan->lowongans as $lowongan)
                        <tr>
                            <td><strong>{{ $lowongan->judul }}</strong></td>
                            <td>{{ $lowongan->kategoriPekerjaan->nama_kategori ?? '-' }}</td>
                            <td>{{ $lowongan->jenis_pekerjaan }}</td>
                            <td>{{ ucfirst($lowongan->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</main>

</body>
</html>