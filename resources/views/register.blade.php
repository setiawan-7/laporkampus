
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa | LaporKampus</title>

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
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #f3f6fb;
            color: #1e293b;
        }

        .card {
            width: 100%;
            max-width: 480px;
            padding: 38px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 35px #0f172a12;
        }

        .logo {
            color: #142747;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 28px;
        }

        .logo span {
            color: #2563eb;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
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
            margin-bottom: 19px;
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

        .login {
            margin-top: 23px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        a {
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <main class="card">
        <div class="logo">Lapor<span>Kampus</span></div>

        <h1>Buat Akun Mahasiswa</h1>
        <p class="subtitle">
            Daftar untuk mulai menyampaikan keluhan dan
            memantau laporan kampusmu.
        </p>
        @if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

        
<form action="{{ route('register.store') }}" method="POST">
    @csrf

    <label for="name">Nama Lengkap</label>
    <input type="text" id="name" name="name"
           placeholder="Masukkan nama lengkap"
           value="{{ old('name') }}" required>

    <label for="email">Email Mahasiswa</label>
    <input type="email" id="email" name="email"
           placeholder="Masukkan email"
           value="{{ old('email') }}" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password"
           placeholder="Buat password" required>

    <label for="access_code">Kode Akses Mahasiswa</label>
    <input type="password" id="access_code" name="access_code"
           placeholder="Masukkan kode akses mahasiswa"
           autocomplete="off" required>

    <button type="submit">Daftar Sekarang</button>
</form>


        <p class="login">
            Sudah punya akun?
            <a href="/login">Masuk di sini</a>
        </p>
    </main>

</body>
</html>
