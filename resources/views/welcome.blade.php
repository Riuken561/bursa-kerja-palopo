
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bursa Kerja Palopo | Temukan Kariermu</title>

    <style>
        /* =========================
           RESET DAN GLOBAL
        ========================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #155eef;
            --primary-dark: #1049bd;
            --dark: #172b4d;
            --muted: #64748b;
            --light: #f5f8ff;
            --white: #ffffff;
            --border: #e5eaf2;
            --success: #159957;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--dark);
            background: var(--white);
            line-height: 1.6;
            padding-top: 78px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font: inherit;
        }

        .container {
            width: 88%;
            max-width: 1250px;
            margin: auto;
        }

        /* =========================
           NAVBAR
        ========================= */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 78px;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .navbar {
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            color: var(--primary);
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a {
            color: var(--dark);
            transition: 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 7px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: 0.2s;
        }

        .btn-outline {
            border: 1px solid #d8e1f0;
            color: var(--dark);
            background: white;
        }

        .btn-outline:hover {
            background: var(--light);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* =========================
           HERO SECTION
        ========================= */
        .hero {
            background: linear-gradient(120deg, #155eef, #4385ff);
            padding: 75px 0;
            color: white;
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr;
            align-items: center;
            gap: 55px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 13px;
        }

        .hero h1 {
            font-size: 44px;
            line-height: 1.2;
            margin: 22px 0;
            max-width: 700px;
        }

        .hero-description {
            font-size: 16px;
            color: #e8efff;
            max-width: 650px;
            margin-bottom: 28px;
        }

        .search-box {
            display: flex;
            gap: 8px;
            background: white;
            padding: 8px;
            border-radius: 10px;
            max-width: 700px;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 13px;
            color: var(--dark);
        }

        .search-box button {
            border: none;
            background: var(--primary);
            color: white;
            padding: 13px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .search-box button:hover {
            background: var(--primary-dark);
        }

        .hero-note {
            margin-top: 18px;
            font-size: 13px;
            color: #e8efff;
        }

        /* =========================
           HERO PANEL
        ========================= */
        .hero-panel {
            background: white;
            color: var(--dark);
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .hero-panel h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .hero-panel > p {
            color: var(--muted);
            font-size: 13px;
        }

        .quick-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 22px;
        }

        .quick-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1ff;
            border-radius: 10px;
            font-size: 22px;
        }

        .quick-item h4 {
            font-size: 14px;
        }

        .quick-item span {
            color: var(--muted);
            font-size: 12px;
        }

        /* =========================
           SECTION UMUM
        ========================= */
        section {
            scroll-margin-top: 90px;
        }

        .section {
            padding: 75px 0;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .section-heading h2 {
            font-size: 27px;
            margin-bottom: 5px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .text-link {
            color: var(--primary);
            font-size: 14px;
            font-weight: bold;
        }

        .text-link:hover {
            color: var(--primary-dark);
        }

        /* =========================
           KATEGORI PEKERJAAN
        ========================= */
        .categories {
            background: var(--light);
            padding: 75px 0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 25px 20px;
            transition: 0.25s;
        }

        .category-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(21,94,239,0.08);
        }

        .category-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf1ff;
            border-radius: 12px;
            font-size: 25px;
            margin-bottom: 17px;
        }

        .category-card h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .category-card p {
            color: var(--muted);
            font-size: 13px;
        }

        /* =========================
           LOWONGAN PEKERJAAN
        ========================= */
        .jobs {
            padding: 75px 0;
        }

        .job-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .job-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 23px;
            background: white;
            transition: 0.25s;
        }

        .job-card:hover {
            border-color: var(--primary);
            box-shadow: 0 10px 25px rgba(21,94,239,0.08);
            transform: translateY(-4px);
        }

        .job-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .company-icon {
            width: 48px;
            height: 48px;
            background: #eaf1ff;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        .job-tag {
            background: #fff5df;
            color: #a66a00;
            font-size: 11px;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: bold;
        }

        .job-card h3 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .company-name {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .job-info {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            padding-bottom: 18px;
        }

        .job-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 17px;
            font-size: 12px;
        }

        .job-bottom strong {
            color: var(--primary);
        }

        .job-bottom a {
            color: var(--primary);
            font-weight: bold;
        }

        /* =========================
           PELATIHAN
        ========================= */
        .training {
            background: var(--light);
            padding: 70px 0;
        }

        .training-box {
            background: linear-gradient(110deg, #155eef, #4385ff);
            color: white;
            padding: 45px;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .training-box h2 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .training-box p {
            color: #e8efff;
            max-width: 650px;
            font-size: 14px;
        }

        .training-box .btn {
            background: white;
            color: var(--primary);
            white-space: nowrap;
        }

        .training-box .btn:hover {
            background: #edf3ff;
        }

        /* =========================
           PERUSAHAAN
        ========================= */
        .employer {
            padding: 75px 0;
            text-align: center;
        }

        .employer h2 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .employer p {
            color: var(--muted);
            max-width: 650px;
            margin: 0 auto 25px;
            font-size: 14px;
        }

        /* =========================
           FOOTER
        ========================= */
        footer {
            background: #102b55;
            color: white;
            padding: 55px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 45px;
            margin-bottom: 40px;
        }

        .footer-grid h3 {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .footer-grid p {
            color: #bdcbe1;
            font-size: 13px;
            max-width: 400px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .footer-links a {
            color: #bdcbe1;
            font-size: 13px;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            border-top: 1px solid rgba(255,255,255,0.15);
            padding-top: 20px;
            text-align: center;
            color: #bdcbe1;
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE TABLET
        ========================= */
        @media (max-width: 950px) {
            .hero-content {
                grid-template-columns: 1fr;
            }

            .hero-panel {
                max-width: 600px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .job-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                gap: 15px;
            }

            .brand {
                font-size: 18px;
            }
        }

        /* =========================
           RESPONSIVE HP
        ========================= */
        @media (max-width: 600px) {
            body {
                padding-top: 115px;
            }

            header {
                height: auto;
            }

            .container {
                width: 92%;
            }

            .navbar {
                min-height: 115px;
                height: auto;
                padding: 12px 0;
                flex-wrap: wrap;
                gap: 12px;
            }

            .brand {
                font-size: 17px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: space-between;
                gap: 8px;
                font-size: 12px;
            }

            .nav-actions {
                gap: 7px;
            }

            .nav-actions .btn {
                padding: 8px 11px;
                font-size: 12px;
            }

            .hero {
                padding: 50px 0;
            }

            .hero h1 {
                font-size: 31px;
            }

            .hero-description {
                font-size: 14px;
            }

            .search-box {
                flex-direction: column;
            }

            .search-box button {
                width: 100%;
            }

            .section,
            .categories,
            .jobs,
            .training,
            .employer {
                padding: 50px 0;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .category-grid,
            .job-grid {
                grid-template-columns: 1fr;
            }

            .training-box {
                padding: 28px;
                flex-direction: column;
                align-items: flex-start;
            }

            .training-box h2 {
                font-size: 23px;
            }

            .employer h2 {
                font-size: 24px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================= -->
    <header>
        <div class="container">
            <nav class="navbar">

                <a href="/" class="brand">
                    BURSA KERJA PALOPO
                </a>

                <div class="nav-links">
                    <a href="/">Beranda</a>
                    <a href="/lowongan">Lowongan</a>
                    <a href="#kategori">Kategori</a>
                    <a href="#pelatihan">Pelatihan</a>
                </div>

                <div class="nav-actions">
    @if (Auth::check() && Auth::user()->role === 'pelamar')
        <a href="{{ route('pelamar.dashboard') }}" class="btn btn-primary">Dashboard Pelamar</a>
    @elseif (Auth::check() && Auth::user()->role === 'perusahaan')
        <a href="{{ route('perusahaan.dashboard') }}" class="btn btn-primary">Dashboard Perusahaan</a>
    @elseif (Auth::check() && Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
    @else
        <a href="{{ route('pelamar.login') }}" class="btn btn-outline">Masuk</a>
        <a href="{{ route('pelamar.register') }}" class="btn btn-primary">Daftar</a>
    @endif
</div>
            </nav>
        </div>
    </header>

    <!-- =========================
         HERO
    ========================= -->
    <section class="hero">
        <div class="container hero-content">

            <div>
                <span class="hero-label">
                    Portal Karier Lokal Kota Palopo
                </span>

                <h1>
                    Temukan Peluang Kerja dan Bangun Masa Depanmu
                </h1>

                <p class="hero-description">
                    Dapatkan informasi lowongan pekerjaan, kebutuhan tenaga kerja,
                    serta pelatihan keterampilan untuk meningkatkan peluang karier
                    masyarakat Kota Palopo.
                </p>

                <form class="search-box" action="/lowongan" method="GET">
                    <input
                        type="text"
                        name="q"
                        placeholder="Cari posisi pekerjaan atau bidang keahlian..."
                    >

                    <button type="submit">
                        Cari Pekerjaan
                    </button>
                </form>

                <div class="hero-note">
                    Informasi pekerjaan dan pelatihan dalam satu platform.
                </div>
            </div>

            <div class="hero-panel">
                <h3>Jelajahi Layanan Kami</h3>

                <p>
                    Temukan layanan yang mendukung perjalanan kariermu.
                </p>

                <div class="quick-item">
                    <div class="quick-icon">💼</div>
                    <div>
                        <h4>Informasi Lowongan</h4>
                        <span>Jelajahi peluang pekerjaan</span>
                    </div>
                </div>

                <div class="quick-item">
                    <div class="quick-icon">🏢</div>
                    <div>
                        <h4>Profil Perusahaan</h4>
                        <span>Kenali perusahaan penyedia kerja</span>
                    </div>
                </div>

                <div class="quick-item">
                    <div class="quick-icon">🎓</div>
                    <div>
                        <h4>Pelatihan Keterampilan</h4>
                        <span>Tingkatkan kompetensi diri</span>
                    </div>
                </div>

                <div class="quick-item">
                    <div class="quick-icon">📊</div>
                    <div>
                        <h4>Pemetaan Tenaga Kerja</h4>
                        <span>Kenali kebutuhan bidang pekerjaan</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- =========================
         KATEGORI
    ========================= -->
    <section class="categories" id="kategori">
        <div class="container">

            <div class="section-heading">
                <div>
                    <h2>Jelajahi Bidang Pekerjaan</h2>
                    <p>
                        Temukan peluang sesuai minat dan keahlianmu.
                    </p>
                </div>
            </div>

            <div class="category-grid">

                <div class="category-card">
                    <div class="category-icon">💻</div>
                    <h3>Teknologi Informasi</h3>
                    <p>
                        IT, programmer, jaringan, dan desain digital.
                    </p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🏥</div>
                    <h3>Kesehatan</h3>
                    <p>
                        Tenaga medis dan pelayanan kesehatan.
                    </p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🏪</div>
                    <h3>Perdagangan</h3>
                    <p>
                        Penjualan, pemasaran, dan pelayanan pelanggan.
                    </p>
                </div>

                <div class="category-card">
                    <div class="category-icon">🏗️</div>
                    <h3>Teknik dan Industri</h3>
                    <p>
                        Teknisi, konstruksi, dan tenaga produksi.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================
         LOWONGAN
    ========================= -->
    

    <!-- =========================
         PELATIHAN
    ========================= -->
    <section class="training" id="pelatihan">
        <div class="container">

            <div class="training-box">
                <div>
                    <h2>
                        Tingkatkan Keterampilan dan Kompetensimu
                    </h2>

                    <p>
                        Temukan informasi pelatihan yang dapat membantu
                        mempersiapkan diri menghadapi kebutuhan dunia kerja.
                    </p>
                </div>

                <a href="#" class="btn">
                    Jelajahi Pelatihan →
                </a>
            </div>

        </div>
    </section>

    <!-- =========================
         PERUSAHAAN
    ========================= -->
    <section class="employer">
        <div class="container">

            <h2>Anda Mewakili Perusahaan?</h2>

            <p>
                Publikasikan kebutuhan tenaga kerja dan jangkau calon pekerja
                melalui Bursa Kerja Lokal Kota Palopo.
            </p>

            <a href="#" class="btn btn-primary">
                Daftarkan Perusahaan
            </a>

        </div>
    </section>

    <!-- =========================
         FOOTER
    ========================= -->
    <footer>
        <div class="container">

            <div class="footer-grid">

                <div>
                    <h3>BURSA KERJA PALOPO</h3>

                    <p>
                        Sistem informasi bursa kerja lokal, pemetaan kebutuhan
                        tenaga kerja, dan pelatihan keterampilan berbasis web
                        di Kota Palopo.
                    </p>
                </div>

                <div>
                    <h3>Navigasi</h3>

                    <div class="footer-links">
                        <a href="/">Beranda</a>
                        <a href="/lowongan">Lowongan Kerja</a>
                        <a href="/#pelatihan">Pelatihan</a>
                    </div>
                </div>

                <div>
                    <h3>Layanan</h3>

                    <div class="footer-links">
                        <a href="/#kategori">Kategori Pekerjaan</a>
                        <a href="/lowongan">Informasi Lowongan</a>
                        <a href="/#pelatihan">Informasi Pelatihan</a>
                    </div>
                </div>

            </div>

            <div class="copyright">
                © 2026 Bursa Kerja Lokal Kota Palopo.
                Seluruh hak cipta dilindungi.
            </div>

        </div>
    </footer>

</body>
</html>
