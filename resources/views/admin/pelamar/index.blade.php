<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelamar | Admin Bursa Kerja Palopo</title>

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

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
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
            padding: 35px 5%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h1 {
            color: #172b4d;
            font-size: 26px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #667085;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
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

        .btn-info {
            background: #0ea5e9;
            color: white;
            padding: 7px 12px;
            font-size: 13px;
        }

        .btn-info:hover {
            background: #0284c7;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            padding: 7px 12px;
            font-size: 13px;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 7px 12px;
            font-size: 13px;
        }

        .btn-danger:hover {
            background: #dc2626;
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

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #f8fafc;
            color: #344054;
            font-weight: bold;
        }

        .sub-text {
            display: block;
            color: #667085;
            font-size: 12px;
            margin-top: 4px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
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

        .badge-kecamatan {
            background: #eaf1ff;
            color: #155eef;
            border-radius: 6px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .empty-row {
            text-align: center;
            color: #667085;
            padding: 35px 16px;
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>Bursa Kerja Palopo | Admin</h2>

    <div class="nav-right">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.lowongan.index') }}" class="nav-link">Kelola Lowongan</a>
        <a href="{{ route('admin.kategori.index') }}" class="nav-link">Kelola Kategori</a>
        <a href="{{ route('admin.pelatihan.index') }}" class="nav-link">Kelola Pelatihan</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Kelola Data Pelamar</h1>
            <p>Daftar pencari kerja yang tercatat pada sistem Bursa Kerja Palopo.</p>
        </div>

        <a href="{{ route('admin.pelamar.create') }}" class="btn btn-primary">+ Tambah Pelamar</a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap &amp; NIK</th>
                    <th>Kontak</th>
                    <th>Kecamatan</th>
                    <th>Pendidikan &amp; Keahlian</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelamars as $index => $pelamar)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $pelamar->nama_lengkap }}</strong>
                            <span class="sub-text">NIK: {{ $pelamar->nik ?: '-' }}</span>
                            <span class="sub-text">{{ $pelamar->jenis_kelamin }}</span>
                        </td>
                        <td>
                            {{ $pelamar->email }}
                            <span class="sub-text">HP: {{ $pelamar->no_hp }}</span>
                        </td>
                        <td>
                            <span class="badge badge-kecamatan">{{ $pelamar->kecamatan }}</span>
                        </td>
                        <td>
                            <strong>{{ $pelamar->pendidikan_terakhir }}</strong>
                            <span class="sub-text">{{ $pelamar->keahlian ? \Illuminate\Support\Str::limit($pelamar->keahlian, 45) : '-' }}</span>
                        </td>
                        <td>
                            @if ($pelamar->status === 'mencari_kerja')
                                <span class="badge badge-mencari">Mencari Kerja</span>
                            @else
                                <span class="badge badge-bekerja">Sudah Bekerja</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.pelamar.show', $pelamar) }}" class="btn btn-info">Detail</a>
                                <a href="{{ route('admin.pelamar.edit', $pelamar) }}" class="btn btn-warning">Edit</a>

                                <form action="{{ route('admin.pelamar.destroy', $pelamar) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data pelamar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">
                            Belum ada data pelamar. Klik <strong>+ Tambah Pelamar</strong> untuk menambahkan data pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>