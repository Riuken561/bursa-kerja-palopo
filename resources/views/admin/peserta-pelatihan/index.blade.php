<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peserta Pelatihan | Admin Bursa Kerja Palopo</title>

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

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .kpi-card {
            background: white;
            padding: 18px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            border-top: 4px solid #155eef;
        }

        .kpi-card.amber { border-top-color: #f59e0b; }
        .kpi-card.green { border-top-color: #16a34a; }
        .kpi-card.purple { border-top-color: #7c3aed; }
        .kpi-card.red { border-top-color: #ef4444; }

        .kpi-card span {
            display: block;
            font-size: 13px;
            color: #667085;
            margin-bottom: 6px;
        }

        .kpi-card strong {
            font-size: 26px;
            color: #172b4d;
        }

        .filter-card {
            background: white;
            padding: 18px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 220px;
        }

        .filter-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #344054;
            margin-bottom: 5px;
        }

        .filter-group select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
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

        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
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
            min-width: 1000px;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            vertical-align: top;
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
            line-height: 1.5;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-blue { background: #eaf1ff; color: #155eef; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-purple { background: #f3e8ff; color: #6b21a8; }
        .badge-red { background: #fee2e2; color: #991b1b; }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-form select {
            padding: 8px 10px;
            border: 1px solid #d0d5dd;
            border-radius: 6px;
            font-size: 13px;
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
        <a href="{{ route('admin.lowongan.index') }}" class="nav-link">Lowongan</a>
        <a href="{{ route('admin.pelatihan.index') }}" class="nav-link">Pelatihan</a>
        <a href="{{ route('admin.pelamar.index') }}" class="nav-link">Pelamar</a>
        <a href="{{ route('admin.perusahaan.index') }}" class="nav-link">Perusahaan</a>
        <a href="{{ route('admin.statistik.index') }}" class="nav-link">Statistik</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <h1>Kelola Peserta Pelatihan Keterampilan</h1>
        <p>Pantau pendaftar program pelatihan dan perbarui status kelulusan atau kepesertaan pencari kerja.</p>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card">
            <span>Total Pendaftaran</span>
            <strong>{{ $ringkasan['total'] }}</strong>
        </div>

        <div class="kpi-card amber">
            <span>Terdaftar (Menunggu)</span>
            <strong>{{ $ringkasan['terdaftar'] }}</strong>
        </div>

        <div class="kpi-card green">
            <span>Diterima</span>
            <strong>{{ $ringkasan['diterima'] }}</strong>
        </div>

        <div class="kpi-card purple">
            <span>Selesai / Lulus</span>
            <strong>{{ $ringkasan['selesai'] }}</strong>
        </div>

        <div class="kpi-card red">
            <span>Batal</span>
            <strong>{{ $ringkasan['batal'] }}</strong>
        </div>
    </section>

    <section class="filter-card">
        <form action="{{ route('admin.peserta_pelatihan.index') }}" method="GET" class="filter-form">
            <div class="filter-group">
                <label for="pelatihan_id">Filter Program Pelatihan</label>
                <select id="pelatihan_id" name="pelatihan_id">
                    <option value="">-- Semua Program Pelatihan --</option>
                    @foreach ($pelatihans as $item)
                        <option value="{{ $item->id }}" {{ (string) $pelatihanId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->nama_pelatihan }} ({{ $item->penyelenggara }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Filter Status Peserta</label>
                <select id="status" name="status">
                    <option value="">-- Semua Status --</option>
                    <option value="terdaftar" {{ $statusFilter === 'terdaftar' ? 'selected' : '' }}>Terdaftar</option>
                    <option value="diterima" {{ $statusFilter === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ $statusFilter === 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            <a href="{{ route('admin.peserta_pelatihan.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </section>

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
                    <th>Biodata Peserta</th>
                    <th>Program Pelatihan</th>
                    <th>Motivasi &amp; Tanggal Daftar</th>
                    <th>Status Saat Ini</th>
                    <th>Perbarui Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $index => $daftar)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $daftar->pelamar->nama_lengkap ?? '-' }}</strong>
                            <span class="sub-text">Email: {{ $daftar->pelamar->email ?? '-' }}</span>
                            <span class="sub-text">HP: {{ $daftar->pelamar->no_hp ?? '-' }}</span>
                            <span class="sub-text">
                                Kec. {{ $daftar->pelamar->kecamatan ?? '-' }} &bull;
                                {{ $daftar->pelamar->pendidikan_terakhir ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $daftar->pelatihan->nama_pelatihan ?? '-' }}</strong>
                            <span class="sub-text">{{ $daftar->pelatihan->penyelenggara ?? '-' }}</span>
                            <span class="sub-text">
                                {{ $daftar->pelatihan->metode ?? '-' }} &bull;
                                {{ $daftar->pelatihan->kategoriPekerjaan->nama_kategori ?? 'Umum' }}
                            </span>
                        </td>
                        <td>
                            <div style="max-width: 240px; line-height: 1.5; font-size: 13px;">
                                {{ $daftar->motivasi ?: 'Tidak ada catatan motivasi.' }}
                            </div>
                            <span class="sub-text">Daftar: {{ $daftar->created_at->format('d-m-Y H:i') }}</span>
                        </td>
                        <td>
                            @if ($daftar->status === 'diterima')
                                <span class="badge badge-green">Diterima</span>
                            @elseif ($daftar->status === 'selesai')
                                <span class="badge badge-purple">Selesai</span>
                            @elseif ($daftar->status === 'batal')
                                <span class="badge badge-red">Batal</span>
                            @else
                                <span class="badge badge-blue">Terdaftar</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.peserta_pelatihan.status', $daftar) }}" method="POST" class="status-form">
                                @csrf
                                @method('PATCH')

                                <select name="status" required>
                                    <option value="terdaftar" {{ $daftar->status === 'terdaftar' ? 'selected' : '' }}>Terdaftar</option>
                                    <option value="diterima" {{ $daftar->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="selesai" {{ $daftar->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="batal" {{ $daftar->status === 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-row">
                            Belum ada pendaftar pelatihan untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>