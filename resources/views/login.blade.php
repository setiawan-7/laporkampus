
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa | LaporKampus</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f3f6fb;
            color: #1e293b;
        }

        .left {
            width: 50%;
            background: #142747;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 70px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .logo span {
            color: #60a5fa;
        }

        .left h1 {
            font-size: 38px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .left p {
            color: #cbd5e1;
            line-height: 1.8;
            max-width: 430px;
        }

        .right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 35px #0f172a12;
        }

        .login-card h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .register {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .register a {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .left {
                display: none;
            }

            .right {
                width: 100%;
                padding: 20px;
            }

            .login-card {
                padding: 28px;
            }
        }
    </style>
</head>
<body>

    <section class="left">
        <div class="logo">Lapor<span>Kampus</span></div>
        <h1>Sampaikan Keluhanmu, Wujudkan Kampus Lebih Baik.</h1>
        <p>
            Platform pelaporan keluhan mahasiswa yang terstruktur,
            mudah digunakan, dan dibantu teknologi Artificial Intelligence
            untuk membantu mengelompokkan laporan.
        </p>
    </section>

    <section class="right">
        <div class="login-card">
            <h2>Selamat Datang!</h2>
            <p class="subtitle">
                Masuk ke akun mahasiswa LaporKampus.
            </p>

            
<form action="{{ route('login.process') }}" method="POST">
    @csrf

    <label for="email">Email Mahasiswa</label>
    <input
        type="email"
        id="email"
        name="email"
        placeholder="Masukkan email mahasiswa"
        value="{{ old('email') }}"
        required
    >

    <label for="password">Password</label>
    <input
        type="password"
        id="password"
        name="password"
        placeholder="Masukkan password"
        required
    >

    @if ($errors->any())
        <div style="color: red; margin-top: 10px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <button type="submit">Masuk</button>
</form>


            <p class="register">
    Belum punya akun?
    <a href="{{ route('register') }}">Daftar sekarang</a>
</p>
        </div>
    </section>

</body>
</html>
