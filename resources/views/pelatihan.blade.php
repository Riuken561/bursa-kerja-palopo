<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelatihan Keterampilan - Bursa Kerja Palopo</title>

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

        .nav-links a:hover,
        .nav-links a.active {
            color: #155eef;
            font-weight: bold;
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

        /* TRAINING LIST */
        .training-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .training-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            transition: 0.2s;
        }

        .training-card:hover {
            border-color: #155eef;
            transform: translateY(-2px);
        }

        .training-card h3 {
            color: #155eef;
            margin-bottom: 10px;
        }

        .organizer {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .training-info {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
            line-height: 1.7;
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .badge-metode {
            display: inline-block;
            background: #eaf1ff;
            color: #155eef;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-category {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-biaya {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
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

            .training-card {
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
    </header>

    <!-- HERO -->
    <section class="hero">
        <h1>Tingkatkan Keterampilan Kerjamu</h1>
        <p>Ikuti program pelatihan keterampilan terbaru untuk pencari kerja di Kota Palopo.</p>

        <div class="search-box">
            <input
                type="text"
                id="searchInput"
                placeholder="Cari nama pelatihan, penyelenggara, atau kategori..."
            >
            <button type="button" onclick="filterTrainings()">Cari Pelatihan</button>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main class="container">

        <div class="page-title">
            <h2>Daftar Program Pelatihan</h2>
            <p>Pilih pelatihan yang sesuai untuk meningkatkan daya saing dan kesiapan kerja.</p>
        </div>

        <div class="content">

            <!-- FILTER -->
            <aside class="filter">
                <h3>Filter Pelatihan</h3>

                <div class="filter-group">
                    <h4>Kategori Bidang</h4>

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
                    <h4>Metode Pelaksanaan</h4>

                    <label>
                        <input type="checkbox" class="methodFilter" value="Tatap Muka">
                        Tatap Muka
                    </label>

                    <label>
                        <input type="checkbox" class="methodFilter" value="Online">
                        Online
                    </label>

                    <label>
                        <input type="checkbox" class="methodFilter" value="Hybrid">
                        Hybrid
                    </label>
                </div>

                <div class="filter-group">
                    <h4>Biaya</h4>
                    <label>
                        <input type="checkbox" id="freeFilter">
                        Khusus Gratis
                    </label>
                </div>
            </aside>

            <!-- TRAINING LIST -->
            <section class="training-list" id="trainingList">

                @foreach ($pelatihans as $pelatihan)
                    <article class="training-card"
                        data-title="{{ $pelatihan->nama_pelatihan }}"
                        data-organizer="{{ $pelatihan->penyelenggara }}"
                        data-method="{{ $pelatihan->metode }}"
                        data-biaya="{{ $pelatihan->biaya ?: 'Gratis' }}"
                        data-category="{{ $pelatihan->kategori_pekerjaan_id ?? '' }}"
                        data-category-name="{{ $pelatihan->kategoriPekerjaan->nama_kategori ?? '' }}">

                        <div>
                            <h3>{{ $pelatihan->nama_pelatihan }}</h3>
                            <p class="organizer">{{ $pelatihan->penyelenggara }}</p>

                            <p class="training-info">
                                Lokasi: {{ $pelatihan->lokasi }}<br>
                                Jadwal:
                                @if ($pelatihan->tanggal_mulai || $pelatihan->tanggal_selesai)
                                    {{ $pelatihan->tanggal_mulai ? $pelatihan->tanggal_mulai->format('d-m-Y') : '?' }}
                                    s/d
                                    {{ $pelatihan->tanggal_selesai ? $pelatihan->tanggal_selesai->format('d-m-Y') : '?' }}
                                @else
                                    Akan diumumkan
                                @endif
                                <br>
                                Kuota: {{ $pelatihan->kuota ? $pelatihan->kuota . ' peserta' : 'Tidak dibatasi' }}
                            </p>

                            <div class="badges">
                                <span class="badge-metode">{{ $pelatihan->metode }}</span>
                                <span class="badge-biaya">{{ $pelatihan->biaya ?: 'Gratis' }}</span>

                                @if ($pelatihan->kategoriPekerjaan)
                                    <span class="badge-category">{{ $pelatihan->kategoriPekerjaan->nama_kategori }}</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('pelatihan.show', $pelatihan) }}" class="detail-btn">Lihat Detail</a>
                    </article>
                @endforeach

                <div class="empty" id="emptyMessage" style="{{ $pelatihans->isEmpty() ? 'display: block;' : '' }}">
                    <h3>Pelatihan tidak ditemukan</h3>
                    <p>
                        {{ $pelatihans->isEmpty()
                            ? 'Belum ada program pelatihan yang dibuka saat ini.'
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
        function filterTrainings() {
            const keyword = document
                .getElementById('searchInput')
                .value.toLowerCase();

            const selectedCategories = Array.from(
                document.querySelectorAll('.categoryFilter:checked')
            ).map(input => input.value);

            const selectedMethods = Array.from(
                document.querySelectorAll('.methodFilter:checked')
            ).map(input => input.value);

            const freeOnly = document.getElementById('freeFilter').checked;

            const cards = document.querySelectorAll('.training-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const title = (card.dataset.title || '').toLowerCase();
                const organizer = (card.dataset.organizer || '').toLowerCase();
                const categoryName = (card.dataset.categoryName || '').toLowerCase();
                const categoryId = card.dataset.category || '';
                const method = card.dataset.method || '';
                const biaya = (card.dataset.biaya || '').toLowerCase();

                const matchesKeyword =
                    title.includes(keyword) ||
                    organizer.includes(keyword) ||
                    categoryName.includes(keyword);

                const matchesCategory =
                    selectedCategories.length === 0 ||
                    selectedCategories.includes(categoryId);

                const matchesMethod =
                    selectedMethods.length === 0 ||
                    selectedMethods.includes(method);

                const matchesFree =
                    !freeOnly || biaya.includes('gratis') || biaya === '0';

                const show =
                    matchesKeyword &&
                    matchesCategory &&
                    matchesMethod &&
                    matchesFree;

                card.style.display = show ? 'flex' : 'none';

                if (show) {
                    visibleCount++;
                }
            });

            document.getElementById('emptyMessage').style.display =
                visibleCount === 0 ? 'block' : 'none';
        }

        document.getElementById('searchInput')
            .addEventListener('input', filterTrainings);

        document.querySelectorAll('.categoryFilter').forEach(input => {
            input.addEventListener('change', filterTrainings);
        });

        document.querySelectorAll('.methodFilter').forEach(input => {
            input.addEventListener('change', filterTrainings);
        });

        document.getElementById('freeFilter')
            .addEventListener('change', filterTrainings);
    </script>

</body>
</html>