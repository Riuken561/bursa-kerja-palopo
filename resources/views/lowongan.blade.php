<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Kerja - Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1e293b;
            padding-top: 75px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: white;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #155eef;
        }

        .nav-links {
            display: flex;
            gap: 25px;
        }

        .nav-links a:hover {
            color: #155eef;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 7px;
            font-weight: bold;
        }

        .btn-outline {
            border: 1px solid #155eef;
            color: #155eef;
        }

        .btn-primary {
            background: #155eef;
            color: white;
        }

        /* HERO */
        .hero {
            background: linear-gradient(120deg, #155eef, #4385ff);
            color: white;
            padding: 55px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            margin-bottom: 25px;
            color: #e5edff;
        }

        .search-box {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 10px;
            border-radius: 10px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: none;
            outline: none;
            font-size: 15px;
        }

        .search-box button {
            background: #155eef;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 7px;
            cursor: pointer;
        }

        /* CONTENT */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .content {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 25px;
        }

        /* FILTER */
        .filter {
            background: white;
            padding: 22px;
            border-radius: 10px;
            height: fit-content;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .filter h3 {
            margin-bottom: 20px;
        }

        .filter-group {
            margin-bottom: 22px;
        }

        .filter-group h4 {
            margin-bottom: 12px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 12px;
            font-size: 14px;
            cursor: pointer;
        }

        .filter-group input {
            margin-right: 8px;
        }

        .filter-empty {
            font-size: 13px;
            color: #64748b;
        }

        /* JOB LIST */
        .job-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .job-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            transition: 0.2s;
        }

        .job-card:hover {
            border-color: #155eef;
            transform: translateY(-2px);
        }

        .job-card h3 {
            color: #155eef;
            margin-bottom: 10px;
        }

        .company {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .job-info {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .job-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .job-type {
            display: inline-block;
            background: #eaf1ff;
            color: #155eef;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .job-category {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-btn {
            display: inline-block;
            background: #155eef;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            height: fit-content;
            white-space: nowrap;
        }

        .detail-btn:hover {
            background: #1049bd;
        }

        .empty {
            display: none;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #64748b;
            border: 1px solid #e5e7eb;
        }

        footer {
            background: #102b55;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }

        @media(max-width: 768px) {
            body {
                padding-top: 120px;
            }

            .navbar {
                flex-direction: column;
                gap: 12px;
                padding: 12px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
                font-size: 13px;
            }

            .brand {
                font-size: 17px;
            }

            .content {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 26px;
            }

            .search-box {
                flex-direction: column;
            }

            .job-card {
                flex-direction: column;
            }

            .detail-btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar">
            <a href="/" class="brand">BURSA KERJA PALOPO</a>

            <div class="nav-links">
    <a href="/">Beranda</a>
    <a href="{{ route('lowongan.index') }}" class="{{ request()->routeIs('lowongan.*') ? 'active' : '' }}">Lowongan</a>
    <a href="/#kategori">Kategori</a>
    <a href="{{ route('pelatihan.index') }}" class="{{ request()->routeIs('pelatihan.*') ? 'active' : '' }}">Pelatihan</a>
</div>

            <div class="nav-actions" style="flex-wrap: wrap; justify-content: center;">
                @if (Auth::check() && Auth::user()->role === 'pelamar')
                    <a href="{{ route('pelamar.dashboard') }}" class="btn btn-primary">Dashboard Pelamar</a>
                @elseif (Auth::check() && Auth::user()->role === 'perusahaan')
                    <a href="{{ route('perusahaan.dashboard') }}" class="btn btn-primary">Dashboard Perusahaan</a>
                @elseif (Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                @else
                    <a href="{{ route('pelamar.login') }}" class="btn btn-outline">Masuk Pelamar</a>
                    <a href="{{ route('pelamar.register') }}" class="btn btn-primary">Daftar Pelamar</a>
                    <a href="{{ route('perusahaan.login') }}" class="btn btn-outline">Perusahaan</a>
                @endif
            </div>
        </nav>
    </header>

    <!-- HERO -->
    <section class="hero">
        <h1>Temukan Lowongan Kerja Impianmu</h1>
        <p>Jelajahi peluang kerja terbaru di Kota Palopo.</p>

        <div class="search-box">
            <input
                type="text"
                id="searchInput"
                placeholder="Cari posisi, perusahaan, atau kategori..."
            >
            <button type="button" onclick="filterJobs()">Cari Lowongan</button>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="container">

        <div class="page-title">
            <h2>Daftar Lowongan Kerja</h2>
            <p>Temukan pekerjaan yang sesuai dengan kemampuan dan minatmu.</p>
        </div>

        <div class="content">

            <!-- FILTER -->
            <aside class="filter">
                <h3>Filter Lowongan</h3>

                <div class="filter-group">
                    <h4>Kategori Pekerjaan</h4>

                    @forelse ($kategoris as $kategori)
                        <label>
                            <input type="checkbox" class="categoryFilter" value="{{ $kategori->id }}">
                            {{ $kategori->nama_kategori }}
                        </label>
                    @empty
                        <p class="filter-empty">Belum ada kategori tersedia.</p>
                    @endforelse
                </div>

                <div class="filter-group">
                    <h4>Jenis Pekerjaan</h4>

                    <label>
                        <input type="checkbox" class="typeFilter" value="Full Time">
                        Full Time
                    </label>

                    <label>
                        <input type="checkbox" class="typeFilter" value="Part Time">
                        Part Time
                    </label>

                    <label>
                        <input type="checkbox" class="typeFilter" value="Freelance">
                        Freelance
                    </label>

                    <label>
                        <input type="checkbox" class="typeFilter" value="Magang">
                        Magang
                    </label>
                </div>

                <div class="filter-group">
                    <h4>Lokasi</h4>
                    <label>
                        <input type="checkbox" id="palopoFilter">
                        Kota Palopo
                    </label>
                </div>
            </aside>

            <!-- JOB LIST -->
            <section class="job-list" id="jobList">

                @foreach ($lowongans as $lowongan)
                    <article class="job-card"
                        data-title="{{ $lowongan->judul }}"
                        data-company="{{ $lowongan->perusahaan }}"
                        data-type="{{ $lowongan->jenis_pekerjaan }}"
                        data-location="{{ $lowongan->lokasi }}"
                        data-category="{{ $lowongan->kategori_pekerjaan_id ?? '' }}"
                        data-category-name="{{ $lowongan->kategoriPekerjaan->nama_kategori ?? '' }}">

                        <div>
                            <h3>{{ $lowongan->judul }}</h3>
                            <p class="company">{{ $lowongan->perusahaan }}</p>

                            <p class="job-info">
                                Lokasi: {{ $lowongan->lokasi }}<br>
                                Gaji: {{ $lowongan->gaji ?: 'Tidak dicantumkan' }}<br>
                                Pendidikan: {{ $lowongan->pendidikan }}
                                @if ($lowongan->batas_lamaran)
                                    <br>Batas Lamaran: {{ $lowongan->batas_lamaran->format('d-m-Y') }}
                                @endif
                            </p>

                            <div class="job-badges">
                                <span class="job-type">{{ $lowongan->jenis_pekerjaan }}</span>

                                @if ($lowongan->kategoriPekerjaan)
                                    <span class="job-category">{{ $lowongan->kategoriPekerjaan->nama_kategori }}</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('lowongan.show', $lowongan) }}" class="detail-btn">Lihat Detail</a>
                    </article>
                @endforeach

                <div class="empty" id="emptyMessage" style="{{ $lowongans->isEmpty() ? 'display: block;' : '' }}">
                    <h3>Lowongan tidak ditemukan</h3>
                    <p>
                        {{ $lowongans->isEmpty()
                            ? 'Belum ada lowongan kerja aktif yang tersedia saat ini.'
                            : 'Coba gunakan kata kunci atau filter yang berbeda.' }}
                    </p>
                </div>

            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Bursa Kerja Palopo. Semua Hak Dilindungi.</p>
    </footer>

    <!-- JAVASCRIPT SEARCH & FILTER -->
    <script>
        function filterJobs() {
            const keyword = document
                .getElementById('searchInput')
                .value.toLowerCase();

            const selectedCategories = Array.from(
                document.querySelectorAll('.categoryFilter:checked')
            ).map(input => input.value);

            const selectedTypes = Array.from(
                document.querySelectorAll('.typeFilter:checked')
            ).map(input => input.value);

            const palopoOnly = document.getElementById('palopoFilter').checked;

            const cards = document.querySelectorAll('.job-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const title = (card.dataset.title || '').toLowerCase();
                const company = (card.dataset.company || '').toLowerCase();
                const categoryName = (card.dataset.categoryName || '').toLowerCase();
                const categoryId = card.dataset.category || '';
                const type = card.dataset.type || '';
                const location = (card.dataset.location || '').toLowerCase();

                const matchesKeyword =
                    title.includes(keyword) ||
                    company.includes(keyword) ||
                    categoryName.includes(keyword);

                const matchesCategory =
                    selectedCategories.length === 0 ||
                    selectedCategories.includes(categoryId);

                const matchesType =
                    selectedTypes.length === 0 ||
                    selectedTypes.includes(type);

                const matchesLocation =
                    !palopoOnly || location.includes('palopo');

                const show =
                    matchesKeyword &&
                    matchesCategory &&
                    matchesType &&
                    matchesLocation;

                card.style.display = show ? 'flex' : 'none';

                if (show) {
                    visibleCount++;
                }
            });

            document.getElementById('emptyMessage').style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

        document.getElementById('searchInput')
            .addEventListener('input', filterJobs);

        document.querySelectorAll('.categoryFilter').forEach(input => {
            input.addEventListener('change', filterJobs);
        });

        document.querySelectorAll('.typeFilter').forEach(input => {
            input.addEventListener('change', filterJobs);
        });

        document.getElementById('palopoFilter')
            .addEventListener('change', filterJobs);
    </script>

</body>
</html>