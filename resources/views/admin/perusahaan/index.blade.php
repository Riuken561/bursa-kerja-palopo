<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Perusahaan | Admin Bursa Kerja Palopo</title>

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
            margin-bottom: 22px;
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

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            padding: 18px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
            transition: 0.2s;
        }

        .summary-card:hover,
        .summary-card.active {
            border-color: #155eef;
        }

        .summary-card span {
            display: block;
            font-size: 13px;
            color: #667085;
            margin-bottom: 8px;
        }

        .summary-card strong {
            font-size: 26px;
            color: #172b4d;
        }

        .text-warning {
            color: #b45309 !important;
        }

        .text-success {
            color: #15803d !important;
        }

        .text-danger {
            color: #b91c1c !important;
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter-tab {
            padding: 8px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            background: white;
            color: #344054;
            border: 1px solid #d0d5dd;
        }

        .filter-tab.active {
            background: #155eef;
            color: white;
            border-color: #155eef;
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
            min-width: 980px;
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

        .badge-kecamatan {
            background: #eaf1ff;
            color: #155eef;
            border-radius: 6px;
        }

        .badge-count {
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
    <h2>Bursa Kerja Palopo | Admin</h2>

    <div class="nav-right">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.lowongan.index') }}" class="nav-link">Kelola Lowongan</a>
        <a href="{{ route('admin.kategori.index') }}" class="nav-link">Kelola Kategori</a>
        <a href="{{ route('admin.pelatihan.index') }}" class="nav-link">Kelola Pelatihan</a>
        <a href="{{ route('admin.pelamar.index') }}" class="nav-link">Kelola Pelamar</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Kelola &amp; Verifikasi Perusahaan</h1>
            <p>Daftar perusahaan pemberi kerja di Kota Palopo beserta status verifikasinya.</p>
        </div>

        <a href="{{ route('admin.perusahaan.create') }}" class="btn btn-primary">+ Tambah Perusahaan</a>
    </div>

    <div class="summary-grid">
        <a href="{{ route('admin.perusahaan.index') }}" class="summary-card {{ $statusFilter === null ? 'active' : '' }}">
            <span>Total Perusahaan</span>
            <strong>{{ $ringkasan['total'] }}</strong>
        </a>

        <a href="{{ route('admin.perusahaan.index', ['status' => 'menunggu']) }}" class="summary-card {{ $statusFilter === 'menunggu' ? 'active' : '' }}">
            <span>Menunggu Verifikasi</span>
            <strong class="text-warning">{{ $ringkasan['menunggu'] }}</strong>
        </a>

        <a href="{{ route('admin.perusahaan.index', ['status' => 'terverifikasi']) }}" class="summary-card {{ $statusFilter === 'terverifikasi' ? 'active' : '' }}">
            <span>Terverifikasi</span>
            <strong class="text-success">{{ $ringkasan['terverifikasi'] }}</strong>
        </a>

        <a href="{{ route('admin.perusahaan.index', ['status' => 'ditolak']) }}" class="summary-card {{ $statusFilter === 'ditolak' ? 'active' : '' }}">
            <span>Ditolak</span>
            <strong class="text-danger">{{ $ringkasan['ditolak'] }}</strong>
        </a>
    </div>

    <div class="filter-bar">
        <a href="{{ route('admin.perusahaan.index') }}" class="filter-tab {{ $statusFilter === null ? 'active' : '' }}">
            Semua ({{ $ringkasan['total'] }})
        </a>
        <a href="{{ route('admin.perusahaan.index', ['status' => 'menunggu']) }}" class="filter-tab {{ $statusFilter === 'menunggu' ? 'active' : '' }}">
            Menunggu ({{ $ringkasan['menunggu'] }})
        </a>
        <a href="{{ route('admin.perusahaan.index', ['status' => 'terverifikasi']) }}" class="filter-tab {{ $statusFilter === 'terverifikasi' ? 'active' : '' }}">
            Terverifikasi ({{ $ringkasan['terverifikasi'] }})
        </a>
        <a href="{{ route('admin.perusahaan.index', ['status' => 'ditolak']) }}" class="filter-tab {{ $statusFilter === 'ditolak' ? 'active' : '' }}">
            Ditolak ({{ $ringkasan['ditolak'] }})
        </a>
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
                    <th>Perusahaan &amp; NIB</th>
                    <th>Kontak</th>
                    <th>Kecamatan</th>
                    <th>Lowongan</th>
                    <th>Status Verifikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perusahaans as $index => $perusahaan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $perusahaan->nama_perusahaan }}</strong>
                            <span class="sub-text">{{ $perusahaan->bidang_usaha }}</span>
                            <span class="sub-text">NIB: {{ $perusahaan->nib ?: '-' }}</span>
                        </td>
                        <td>
                            {{ $perusahaan->email }}
                            <span class="sub-text">Telp: {{ $perusahaan->no_telepon }}</span>
                        </td>
                        <td>
                            <span class="badge badge-kecamatan">{{ $perusahaan->kecamatan }}</span>
                        </td>
                        <td>
                            <span class="badge badge-count">{{ $perusahaan->lowongans_count }} Lowongan</span>
                        </td>
                        <td>
                            @if ($perusahaan->status_verifikasi === 'terverifikasi')
                                <span class="badge badge-terverifikasi">Terverifikasi</span>
                            @elseif ($perusahaan->status_verifikasi === 'ditolak')
                                <span class="badge badge-ditolak">Ditolak</span>
                            @else
                                <span class="badge badge-menunggu">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.perusahaan.show', $perusahaan) }}" class="btn btn-info">Detail / Verifikasi</a>
                                <a href="{{ route('admin.perusahaan.edit', $perusahaan) }}" class="btn btn-warning">Edit</a>

                                <form action="{{ route('admin.perusahaan.destroy', $perusahaan) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data perusahaan ini?');">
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
                            Belum ada data perusahaan untuk filter ini. Klik <strong>+ Tambah Perusahaan</strong> untuk menambahkan data baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>