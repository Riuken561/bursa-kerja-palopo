<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1e293b;
        }

        .navbar {
            background: white;
            padding: 18px 5%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            color: #155eef;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #344054;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #155eef;
        }

        .wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        .card h1 {
            color: #172b4d;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #667085;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .reset-box {
            margin-top: 10px;
            padding: 10px 12px;
            background: white;
            border: 1px dashed #16a34a;
            border-radius: 6px;
            font-size: 13px;
            word-break: break-all;
        }

        .reset-box a {
            color: #155eef;
            font-weight: bold;
            text-decoration: underline;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #344054;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #155eef;
        }

        .btn-submit {
            width: 100%;
            background: #155eef;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 6px;
        }

        .btn-submit:hover {
            background: #1049bd;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #667085;
            line-height: 1.8;
        }

        .footer-link a {
            color: #155eef;
            font-weight: bold;
            text-decoration: none;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="/" class="brand">BURSA KERJA PALOPO</a>

    <div class="nav-links">
        <a href="/">Beranda</a>
        <a href="{{ route('lowongan.index') }}">Lowongan</a>
        <a href="{{ route('pelatihan.index') }}">Pelatihan</a>
    </div>
</header>

<main class="wrapper">
    <div class="card">
        <h1>Lupa Password</h1>
        <p class="subtitle">
            Masukkan alamat email akun yang terdaftar. Kami akan membuatkan tautan untuk mengatur ulang password Anda.
        </p>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}

                @if (session('reset_link'))
                    <div class="reset-box">
                        <strong>Tautan Reset (Mode Lokal):</strong><br>
                        <a href="{{ session('reset_link') }}">Klik di sini untuk membuat password baru</a>
                    </div>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Terdaftar</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="Masukkan email akun Anda" required autofocus>
            </div>

            <button type="submit" class="btn-submit">Kirim Tautan Reset Password</button>
        </form>

        <div class="footer-link">
            Kembali ke halaman login:<br>
            <a href="{{ route('pelamar.login') }}">Login Pelamar</a> &bull;
            <a href="{{ route('perusahaan.login') }}">Login Perusahaan</a> &bull;
            <a href="{{ route('admin.login') }}">Login Admin</a>
        </div>
    </div>
</main>

</body>
</html>