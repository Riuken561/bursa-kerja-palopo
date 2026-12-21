<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
        }

        .navbar {
            background: #155eef;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 20px;
        }

        .logout button {
            background: white;
            color: #155eef;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 35px 5%;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #172b4d;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #667085;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 15px;
        }

        .card h3 {
            color: #344054;
            margin-bottom: 10px;
        }

        .card p {
            color: #667085;
            font-size: 14px;
            line-height: 1.5;
        }

        .card-btn {
            display: inline-block;
            background: #155eef;
            color: white;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            width: fit-content;
        }

        .card-btn:hover {
            background: #1049bd;
        }
    </style>
</head>

<body>

<header class="navbar">
    <h2>Bursa Kerja Palopo | Admin</h2>

    <form action="{{ route('admin.logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</header>

<main class="container">

    <div class="welcome">
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p>Dashboard Administrator Bursa Kerja Palopo.</p>
    </div>

    <div class="cards">

        <div class="card">
            <div>
                <h3>Kelola Lowongan</h3>
                <p>Mengelola informasi lowongan pekerjaan.</p>
            </div>
            <a href="{{ route('admin.lowongan.index') }}" class="card-btn">Buka Lowongan</a>
        </div>

        <div class="card">
            <div>
                <h3>Kelola Kategori</h3>
                <p>Mengelola kategori bidang pekerjaan di Kota Palopo.</p>
            </div>
            <a href="{{ route('admin.kategori.index') }}" class="card-btn">Buka Kategori</a>
        </div>

        <div class="card">
            <div>
                <h3>Kelola Pelatihan</h3>
                <p>Mengelola informasi program pelatihan keterampilan.</p>
            </div>
            <a href="{{ route('admin.pelatihan.index') }}" class="card-btn">Buka Pelatihan</a>
        </div>

        <div class="card">
            <div>
                <h3>Kelola Pelamar</h3>
                <p>Mengelola data pencari kerja di Kota Palopo.</p>
            </div>
            <a href="{{ route('admin.pelamar.index') }}" class="card-btn">Buka Pelamar</a>
        </div>

        <div class="card">
            <div>
                <h3>Kelola Perusahaan</h3>
                <p>Mengelola dan memverifikasi data perusahaan pemberi kerja.</p>
            </div>
            <a href="{{ route('admin.perusahaan.index') }}" class="card-btn">Buka Perusahaan</a>
        </div>

        <div class="card">
            <div>
                <h3>Statistik &amp; Pemetaan</h3>
                <p>Melihat statistik dan pemetaan kebutuhan tenaga kerja Kota Palopo.</p>
            </div>
            <a href="{{ route('admin.statistik.index') }}" class="card-btn">Buka Statistik</a>
        </div>


        

        <div class="card">
            <div>
                <h3>Peserta Pelatihan</h3>
                <p>Memantau pendaftar dan memperbarui status peserta pelatihan keterampilan.</p>
            </div>
            <a href="{{ route('admin.peserta_pelatihan.index') }}" class="card-btn">Buka Peserta</a>
        </div>

    </div>

</main>

</body>
</html>