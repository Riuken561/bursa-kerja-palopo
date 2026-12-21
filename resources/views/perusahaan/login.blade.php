<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perusahaan | Bursa Kerja Palopo</title>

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

        .login-card {
            background: white;
            width: 100%;
            max-width: 440px;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        .login-card h1 {
            color: #172b4d;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #667085;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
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
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: #1049bd;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #667085;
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
        <a href="{{ route('perusahaan.register') }}">Daftar Perusahaan</a>
    </div>
</header>

<main class="wrapper">
    <div class="login-card">
        <h1>Login Perusahaan</h1>
        <p class="subtitle">Masuk ke portal pemberi kerja Bursa Kerja Palopo.</p>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('perusahaan.login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Perusahaan</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="Masukkan email perusahaan" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="footer-link">
            Belum terdaftar sebagai perusahaan? <a href="{{ route('perusahaan.register') }}">Daftar sekarang</a>
        </div>
    </div>
</main>

</body>
</html>