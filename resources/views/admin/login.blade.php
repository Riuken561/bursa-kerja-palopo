
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bursa Kerja Palopo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eef4ff;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .logo {
            text-align: center;
            color: #155eef;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            color: #172b4d;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #667085;
            font-size: 14px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #344054;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus {
            border-color: #155eef;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #155eef;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1048bd;
        }

        .error {
            color: #d92d20;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #155eef;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">BURSA KERJA PALOPO</div>

    <h2>Login Administrator</h2>

    <p class="subtitle">
        Silakan masuk untuk mengelola sistem.
    </p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.process') }}" method="POST">
        @csrf

        <label>Email Admin</label>
        <input
            type="email"
            name="email"
            placeholder="Masukkan email admin"
            value="{{ old('email') }}"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >
        <div style="text-align: right; margin: -8px 0 16px;">
    <a href="{{ route('password.request', ['role' => 'admin']) }}" style="font-size: 13px; color: #155eef; text-decoration: none; font-weight: bold;">
        Lupa password?
    </a>
</div>

        <button type="submit">Masuk ke Dashboard</button>
    </form>

    <a href="/" class="back">← Kembali ke Beranda</a>

</div>

</body>
</html>
