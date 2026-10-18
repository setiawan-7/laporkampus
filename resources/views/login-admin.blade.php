
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | LaporKampus</title>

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
            padding: 20px;
            background: #f1f5f9;
            color: #1e293b;
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 38px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 35px #0f172a12;
        }

        .logo {
            color: #142747;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 32px;
        }

        .logo span {
            color: #2563eb;
        }

        .admin-label {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 6px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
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
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 24px;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <main class="card">
        <div class="logo">Lapor<span>Kampus</span></div>

        <div class="admin-label">PANEL ADMINISTRATOR</div>

        <h1>Login Admin</h1>
        <p class="subtitle">
            Masuk untuk memantau laporan dan membantu
            penanganan keluhan mahasiswa.
        </p>

        
<form action="{{ url('/login-admin') }}" method="POST">
    @csrf

    <label for="email">Email Admin</label>
    <input
        type="email"
        id="email"
        name="email"
        placeholder="Masukkan email admin"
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
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <button type="submit">Masuk sebagai Admin</button>
</form>


        <a href="/login" class="back">
            ← Kembali ke Login Mahasiswa
        </a>
    </main>

</body>
</html>
