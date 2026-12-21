<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelamar Masuk | Portal Perusahaan</title>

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
            max-width: 1280px;
            margin: auto;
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
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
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
            min-width: 200px;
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
            min-width: 1020px;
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
        .badge-amber { background: #fef3c7; color: #92400e; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }

        .cv-link {
            display: inline-block;
            margin-top: 6px;
            color: #155eef;
            font-weight: bold;
            font-size: 13px;
            text-decoration: none;
        }

        .cv-link:hover {
            text-decoration: underline;
        }

        .seleksi-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 220px;
        }

        .seleksi-form select,
        .seleksi-form textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #d0d5dd;
            border-radius: 6px;
            font-size: 13px;
        }

        .seleksi-form textarea {
            min-height: 58px;
            resize: vertical;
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
        <a href="{{ route('perusahaan.lowongan.index') }}" class="nav-link">Kelola Lowongan</a>
        <a href="{{ route('perusahaan.lamaran.index') }}" class="nav-link">Pelamar Masuk</a>

        <form action="{{ route('perusahaan.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <h1>Daftar Pelamar Masuk &amp; Seleksi</h1>
        <p>Tinjau profil pelamar, unduh CV, dan perbarui status seleksi untuk lowongan <strong>{{ $perusahaan->nama_perusahaan }}</strong>.</p>
    </div>

    <section class="kpi-grid">
        <div class="kpi-card">
            <span>Total Lamaran Masuk</span>
            <strong>{{ $ringkasan['total'] }}</strong>
        </div>

        <div class="kpi-card amber">
            <span>Menunggu / Diproses</span>
            <strong>{{ $ringkasan['baru_diproses'] }}</strong>
        </div>

        <div class="kpi-card green">
            <span>Diterima</span>
            <strong>{{ $ringkasan['diterima'] }}</strong>
        </div>

        <div class="kpi-card red">
            <span>Ditolak</span>
            <strong>{{ $ringkasan['ditolak'] }}</strong>
        </div>
    </section>

    <section class="filter-card">
        <form action="{{ route('perusahaan.lamaran.index') }}" method="GET" class="filter-form">
            <div class="filter-group">
                <label for="lowongan_id">Filter Lowongan</label>
                <select id="lowongan_id" name="lowongan_id">
                    <option value="">-- Semua Lowongan --</option>
                    @foreach ($lowongans as $item)
                        <option value="{{ $item->id }}" {{ (string) $lowonganId === (string) $item->id ? 'selected' : '' }}>
                            {{ $item->judul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Filter Status Seleksi</label>
                <select id="status" name="status">
                    <option value="">-- Semua Status --</option>
                    <option value="dikirim" {{ $statusFilter === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="diterima" {{ $statusFilter === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="ditolak" {{ $statusFilter === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            <a href="{{ route('perusahaan.lamaran.index') }}" class="btn btn-secondary">Reset</a>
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
                    <th>Biodata Pelamar</th>
                    <th>Lowongan Dilamar</th>
                    <th>Pesan &amp; CV</th>
                    <th>Status Saat Ini</th>
                    <th>Keputusan Seleksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lamarans as $index => $lamaran)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $lamaran->pelamar->nama_lengkap ?? '-' }}</strong>
                            <span class="sub-text">Email: {{ $lamaran->pelamar->email ?? '-' }}</span>
                            <span class="sub-text">HP: {{ $lamaran->pelamar->no_hp ?? '-' }}</span>
                            <span class="sub-text">
                                Kec. {{ $lamaran->pelamar->kecamatan ?? '-' }} &bull;
                                {{ $lamaran->pelamar->pendidikan_terakhir ?? '-' }}
                            </span>
                            @if ($lamaran->pelamar && $lamaran->pelamar->keahlian)
                                <span class="sub-text">Keahlian: {{ $lamaran->pelamar->keahlian }}</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $lamaran->lowongan->judul ?? '-' }}</strong>
                            <span class="sub-text">Melamar: {{ $lamaran->created_at->format('d-m-Y H:i') }}</span>
                        </td>
                        <td>
                            <div style="max-width: 240px; line-height: 1.5; font-size: 13px;">
                                {{ $lamaran->pesan_lamaran ?: 'Tidak ada pesan tambahan.' }}
                            </div>
                            @if ($lamaran->file_cv)
                                <a href="{{ asset('storage/' . $lamaran->file_cv) }}" target="_blank" class="cv-link">
                                    Lihat / Unduh CV (PDF)
                                </a>
                            @else
                                <span class="sub-text">CV tidak dilampirkan</span>
                            @endif
                        </td>
                        <td>
                            @if ($lamaran->status === 'diterima')
                                <span class="badge badge-green">Diterima</span>
                            @elseif ($lamaran->status === 'ditolak')
                                <span class="badge badge-red">Ditolak</span>
                            @elseif ($lamaran->status === 'diproses')
                                <span class="badge badge-amber">Diproses</span>
                            @else
                                <span class="badge badge-blue">Dikirim</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('perusahaan.lamaran.status', $lamaran) }}" method="POST" class="seleksi-form">
                                @csrf
                                @method('PATCH')

                                <select name="status" required>
                                    <option value="dikirim" {{ $lamaran->status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                    <option value="diproses" {{ $lamaran->status === 'diproses' ? 'selected' : '' }}>Diproses (Wawancara)</option>
                                    <option value="diterima" {{ $lamaran->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" {{ $lamaran->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>

                                <textarea name="catatan_perusahaan"
                                          placeholder="Catatan untuk pelamar (misal: jadwal wawancara)...">{{ $lamaran->catatan_perusahaan }}</textarea>

                                <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-row">
                            Belum ada pelamar masuk untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>