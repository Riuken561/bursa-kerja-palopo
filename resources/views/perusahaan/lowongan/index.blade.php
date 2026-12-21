<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lowongan Saya | Portal Perusahaan</title>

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
            max-width: 1220px;
            margin: auto;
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
            min-width: 940px;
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

        .badge-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .badge-ditutup {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-type {
            background: #eaf1ff;
            color: #155eef;
            border-radius: 6px;
        }

        .badge-category {
            background: #f1f5f9;
            color: #334155;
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
    <h2>Portal Perusahaan | Bursa Kerja Palopo</h2>

    <div class="nav-right">
        <a href="{{ route('perusahaan.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('lowongan.index') }}" class="nav-link">Lihat Bursa Lowongan</a>

        <form action="{{ route('perusahaan.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Kelola Lowongan Saya</h1>
            <p>Daftar lowongan pekerjaan yang dipublikasikan oleh <strong>{{ $perusahaan->nama_perusahaan }}</strong>.</p>
        </div>

        <a href="{{ route('perusahaan.lowongan.create') }}" class="btn btn-primary">+ Pasang Lowongan Baru</a>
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
                    <th>Judul &amp; Pendidikan</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Jenis</th>
                    <th>Gaji</th>
                    <th>Batas Lamaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lowongans as $index => $lowongan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $lowongan->judul }}</strong>
                            <span class="sub-text">Pendidikan: {{ $lowongan->pendidikan }}</span>
                        </td>
                        <td>
                            @if ($lowongan->kategoriPekerjaan)
                                <span class="badge badge-category">{{ $lowongan->kategoriPekerjaan->nama_kategori }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $lowongan->lokasi }}</td>
                        <td>
                            <span class="badge badge-type">{{ $lowongan->jenis_pekerjaan }}</span>
                        </td>
                        <td>{{ $lowongan->gaji ?: '-' }}</td>
                        <td>{{ $lowongan->batas_lamaran ? $lowongan->batas_lamaran->format('d-m-Y') : '-' }}</td>
                        <td>
                            @if ($lowongan->status === 'aktif')
                                <span class="badge badge-aktif">Aktif</span>
                            @else
                                <span class="badge badge-ditutup">Ditutup</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                @if ($lowongan->status === 'aktif')
                                    <a href="{{ route('lowongan.show', $lowongan) }}" target="_blank" class="btn btn-info">Lihat</a>
                                @endif

                                <a href="{{ route('perusahaan.lowongan.edit', $lowongan) }}" class="btn btn-warning">Edit</a>

                                <form action="{{ route('perusahaan.lowongan.destroy', $lowongan) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-row">
                            Anda belum memasang lowongan pekerjaan. Klik <strong>+ Pasang Lowongan Baru</strong> untuk mempublikasikan lowongan pertama Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>