<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik &amp; Pemetaan | Admin Bursa Kerja Palopo</title>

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

        .btn-print {
            background: #155eef;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #1049bd;
        }

        /* KPI CARDS */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .kpi-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            border-top: 4px solid #155eef;
        }

        .kpi-card.green { border-top-color: #16a34a; }
        .kpi-card.amber { border-top-color: #f59e0b; }
        .kpi-card.purple { border-top-color: #7c3aed; }
        .kpi-card.teal { border-top-color: #0d9488; }

        .kpi-card .label {
            font-size: 13px;
            color: #667085;
            margin-bottom: 8px;
        }

        .kpi-card .value {
            font-size: 30px;
            font-weight: bold;
            color: #172b4d;
            margin-bottom: 8px;
        }

        .kpi-card .sub {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        /* SECTIONS */
        .section-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        .section-card h2 {
            color: #172b4d;
            font-size: 19px;
            margin-bottom: 6px;
        }

        .section-desc {
            color: #667085;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        th, td {
            padding: 12px 14px;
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

        /* BAR VISUAL */
        .bar-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .bar-item-head {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .bar-track {
            width: 100%;
            height: 10px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #155eef;
            border-radius: 999px;
        }

        .bar-fill.green { background: #16a34a; }
        .bar-fill.amber { background: #f59e0b; }

        .mini-bar {
            width: 120px;
            height: 8px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-selaras {
            background: #dcfce7;
            color: #166534;
        }

        .badge-butuh {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-netral {
            background: #f1f5f9;
            color: #475569;
        }

        .empty-text {
            color: #667085;
            font-size: 14px;
            padding: 12px 0;
        }

        @media (max-width: 900px) {
            .two-col {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .navbar, .btn-print {
                display: none !important;
            }
            body {
                background: white;
            }
            .section-card, .kpi-card {
                box-shadow: none;
                border: 1px solid #d0d5dd;
            }
        }
    </style>
</head>

<body>

@php
    $maxKategoriLowongan = max($pemetaanKategori->max('lowongans_count') ?? 0, 1);
    $maxJenis = max($distribusiJenis->max('total') ?? 0, 1);
    $maxPendidikan = max($distribusiPendidikan->max('total') ?? 0, 1);
@endphp

<header class="navbar">
    <h2>Bursa Kerja Palopo | Admin</h2>

    <div class="nav-right">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        <a href="{{ route('admin.lowongan.index') }}" class="nav-link">Kelola Lowongan</a>
        <a href="{{ route('admin.kategori.index') }}" class="nav-link">Kelola Kategori</a>
        <a href="{{ route('admin.pelatihan.index') }}" class="nav-link">Kelola Pelatihan</a>
        <a href="{{ route('admin.pelamar.index') }}" class="nav-link">Kelola Pelamar</a>
        <a href="{{ route('admin.perusahaan.index') }}" class="nav-link">Kelola Perusahaan</a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</header>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Statistik &amp; Pemetaan Kebutuhan Tenaga Kerja</h1>
            <p>Ringkasan data bursa kerja, sebaran wilayah Kota Palopo, dan keselarasan program pelatihan keterampilan.</p>
        </div>

        <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
    </div>

    <!-- KPI RINGKASAN -->
    <section class="kpi-grid">
        <div class="kpi-card">
            <div class="label">Total Lowongan Kerja</div>
            <div class="value">{{ $ringkasan['total_lowongan'] }}</div>
            <div class="sub">
                Aktif: <strong>{{ $ringkasan['lowongan_aktif'] }}</strong> |
                Ditutup: <strong>{{ $ringkasan['lowongan_ditutup'] }}</strong>
            </div>
        </div>

        <div class="kpi-card green">
            <div class="label">Perusahaan Terdaftar</div>
            <div class="value">{{ $ringkasan['total_perusahaan'] }}</div>
            <div class="sub">
                Terverifikasi: <strong>{{ $ringkasan['perusahaan_terverifikasi'] }}</strong> |
                Menunggu: <strong>{{ $ringkasan['perusahaan_menunggu'] }}</strong> |
                Ditolak: <strong>{{ $ringkasan['perusahaan_ditolak'] }}</strong>
            </div>
        </div>

        <div class="kpi-card amber">
            <div class="label">Total Data Pelamar</div>
            <div class="value">{{ $ringkasan['total_pelamar'] }}</div>
            <div class="sub">
                Mencari Kerja: <strong>{{ $ringkasan['pelamar_mencari'] }}</strong> |
                Sudah Bekerja: <strong>{{ $ringkasan['pelamar_bekerja'] }}</strong>
            </div>
        </div>

        <div class="kpi-card purple">
            <div class="label">Program Pelatihan</div>
            <div class="value">{{ $ringkasan['total_pelatihan'] }}</div>
            <div class="sub">
                Dibuka: <strong>{{ $ringkasan['pelatihan_dibuka'] }}</strong> |
                Total Kategori: <strong>{{ $ringkasan['total_kategori'] }}</strong>
            </div>
        </div>
    </section>

    <!-- PEMETAAN KEBUTUHAN TENAGA KERJA PER KATEGORI -->
    <section class="section-card">
        <h2>Pemetaan Kebutuhan Tenaga Kerja vs Pelatihan per Kategori</h2>
        <p class="section-desc">
            Membandingkan jumlah lowongan kerja (kebutuhan pasar) dengan program pelatihan yang tersedia pada masing-masing bidang pekerjaan.
        </p>

        @if ($pemetaanKategori->isEmpty())
            <p class="empty-text">Belum ada kategori pekerjaan yang ditambahkan.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kategori Bidang</th>
                            <th>Total Lowongan</th>
                            <th>Lowongan Aktif</th>
                            <th>Pelatihan Dibuka</th>
                            <th>Grafik Kebutuhan</th>
                            <th>Rekomendasi Pemetaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pemetaanKategori as $item)
                            @php
                                $persenBar = round(($item->lowongans_count / $maxKategoriLowongan) * 100);
                            @endphp
                            <tr>
                                <td><strong>{{ $item->nama_kategori }}</strong></td>
                                <td>{{ $item->lowongans_count }}</td>
                                <td>{{ $item->lowongans_aktif_count }}</td>
                                <td>{{ $item->pelatihans_dibuka_count }} / {{ $item->pelatihans_count }}</td>
                                <td>
                                    <div class="mini-bar">
                                        <div class="bar-fill" style="width: {{ $persenBar }}%;"></div>
                                    </div>
                                    <span>{{ $item->lowongans_count }}</span>
                                </td>
                                <td>
                                    @if ($item->lowongans_aktif_count > 0 && $item->pelatihans_dibuka_count === 0)
                                        <span class="badge badge-butuh">Perlu Program Pelatihan</span>
                                    @elseif ($item->lowongans_aktif_count > 0 && $item->pelatihans_dibuka_count > 0)
                                        <span class="badge badge-selaras">Selaras</span>
                                    @else
                                        <span class="badge badge-netral">Belum Ada Lowongan Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- DISTRIBUSI JENIS PEKERJAAN & PENDIDIKAN PELAMAR -->
    <div class="two-col">
        <section class="section-card" style="margin-bottom: 0;">
            <h2>Distribusi Jenis Pekerjaan</h2>
            <p class="section-desc">Komposisi lowongan kerja berdasarkan jenis kontrak kerja.</p>

            <div class="bar-list">
                @foreach ($distribusiJenis as $jenis)
                    @php
                        $persen = round(($jenis['total'] / $maxJenis) * 100);
                    @endphp
                    <div>
                        <div class="bar-item-head">
                            <strong>{{ $jenis['label'] }}</strong>
                            <span>{{ $jenis['total'] }} lowongan ({{ $jenis['aktif'] }} aktif)</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ $persen }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="section-card" style="margin-bottom: 0;">
            <h2>Sebaran Pendidikan Terakhir Pelamar</h2>
            <p class="section-desc">Profil latar belakang pendidikan pencari kerja di Kota Palopo.</p>

            @if ($distribusiPendidikan->isEmpty())
                <p class="empty-text">Belum ada data pelamar yang tercatat.</p>
            @else
                <div class="bar-list">
                    @foreach ($distribusiPendidikan as $pend)
                        @php
                            $persen = round(($pend['total'] / $maxPendidikan) * 100);
                        @endphp
                        <div>
                            <div class="bar-item-head">
                                <strong>{{ $pend['pendidikan'] }}</strong>
                                <span>{{ $pend['total'] }} orang ({{ $pend['mencari'] }} mencari kerja)</span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill green" style="width: {{ $persen }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <!-- PEMETAAN SEBARAN 9 KECAMATAN KOTA PALOPO -->
    <section class="section-card">
        <h2>Pemetaan Sebaran Wilayah Kota Palopo (9 Kecamatan)</h2>
        <p class="section-desc">
            Perbandingan jumlah pencari kerja, perusahaan pemberi kerja, dan lowongan aktif pada setiap kecamatan di Kota Palopo.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kecamatan</th>
                        <th>Total Pelamar</th>
                        <th>Mencari Kerja</th>
                        <th>Sudah Bekerja</th>
                        <th>Perusahaan (Terverifikasi)</th>
                        <th>Lowongan Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pemetaanKecamatan as $index => $wilayah)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $wilayah['kecamatan'] }}</strong></td>
                            <td>{{ $wilayah['total_pelamar'] }}</td>
                            <td>{{ $wilayah['pelamar_mencari'] }}</td>
                            <td>{{ $wilayah['pelamar_bekerja'] }}</td>
                            <td>{{ $wilayah['total_perusahaan'] }} ({{ $wilayah['perusahaan_terverifikasi'] }})</td>
                            <td><strong>{{ $wilayah['lowongan_aktif'] }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>