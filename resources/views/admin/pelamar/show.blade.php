<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelamar | Admin Bursa Kerja Palopo</title>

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

        .detail-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 18px;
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

        .badge-mencari {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-bekerja {
            background: #dcfce7;
            color: #166534;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 22px;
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

        .info-full {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .info-full span {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .info-full p {
            font-size: 14px;
            color: #1e293b;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
            flex-wrap: wrap;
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
        <a href="{{ route('admin.pelamar.index') }}" class="nav-link">Kelola Pelamar</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">
    <div class="detail-card">
        <div class="detail-header">
            <div>
                <h1>{{ $pelamar->nama_lengkap }}</h1>
                <p>Detail profil pencari kerja Kota Palopo</p>
            </div>

            @if ($pelamar->status === 'mencari_kerja')
                <span class="badge badge-mencari">Mencari Kerja</span>
            @else
                <span class="badge badge-bekerja">Sudah Bekerja</span>
            @endif
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span>NIK</span>
                <strong>{{ $pelamar->nik ?: '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Jenis Kelamin</span>
                <strong>{{ $pelamar->jenis_kelamin }}</strong>
            </div>

            <div class="info-item">
                <span>Email</span>
                <strong>{{ $pelamar->email }}</strong>
            </div>

            <div class="info-item">
                <span>Nomor HP / WhatsApp</span>
                <strong>{{ $pelamar->no_hp }}</strong>
            </div>

            <div class="info-item">
                <span>Tanggal Lahir</span>
                <strong>{{ $pelamar->tanggal_lahir ? $pelamar->tanggal_lahir->format('d-m-Y') : '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Kecamatan</span>
                <strong>{{ $pelamar->kecamatan }}, Kota Palopo</strong>
            </div>

            <div class="info-item">
                <span>Pendidikan Terakhir</span>
                <strong>{{ $pelamar->pendidikan_terakhir }}</strong>
            </div>

            <div class="info-item">
                <span>Tanggal Terdaftar</span>
                <strong>{{ $pelamar->created_at->format('d-m-Y H:i') }}</strong>
            </div>
        </div>

        <div class="info-full">
            <span>Alamat Lengkap</span>
            <p>{!! $pelamar->alamat ? nl2br(e($pelamar->alamat)) : '-' !!}</p>
        </div>

        <div class="info-full">
            <span>Keahlian / Keterampilan</span>
            <p>{!! $pelamar->keahlian ? nl2br(e($pelamar->keahlian)) : '-' !!}</p>
        </div>

        <div class="actions">
            <a href="{{ route('admin.pelamar.edit', $pelamar) }}" class="btn btn-warning">Edit Data</a>

            <form action="{{ route('admin.pelamar.destroy', $pelamar) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data pelamar ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>

            <a href="{{ route('admin.pelamar.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</main>

</body>
</html>