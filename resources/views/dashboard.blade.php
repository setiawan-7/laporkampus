
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | LaporKampus</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fb;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background: #142747;
            color: white;
            padding: 28px 20px;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 42px;
        }

        .logo span {
            color: #60a5fa;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 24px 32px;
            border-bottom: 1px solid #e2e8f0;
        }

        .content {
            padding: 32px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .muted {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 13px 18px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            margin: 15px 0 8px;
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            text-align: left;
            padding: 16px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        .done {
            background: #dcfce7;
            color: #15803d;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            body {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .logo {
                margin-bottom: 18px;
            }

            .menu a {
                display: inline-block;
                margin: 0 4px 4px 0;
                padding: 10px;
            }

            .topbar {
                padding: 18px 20px;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">Lapor<span>Kampus</span></div>

        <nav class="menu">
            <a href="/dashboard" class="active">Dashboard</a>
            <a href="/buat-laporan">Buat Laporan</a>
            <a href="/riwayat">Riwayat Laporan</a>
            <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" style="
        display: block;
        width: 100%;
        text-align: left;
        color: #cbd5e1;
        background: transparent;
        border: none;
        padding: 14px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    ">
        Keluar
    </button>
</form>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <strong>Dashboard Mahasiswa</strong>
        </header>

        <section class="content">
            <div class="welcome">
                <div>
                    <h1>Halo, {{ Auth::user()->name }}! 👋</h1>
                    <p class="muted">
                        Pantau dan kelola laporan keluhan kampusmu di sini.
                    </p>
                </div>

                <a class="button" href="/buat-laporan">
                    + Buat Laporan
                </a>
            </div>

            <div class="cards">
                <div class="card">
                    <p class="muted">Total Laporan</p>
                    <div class="number">{{ $totalLaporan }}</div>
                    <p class="muted">Semua laporan kamu</p>
                </div>

                <div class="card">
                    <p class="muted">Sedang Diproses</p>
                    <div class="number">{{ $laporanDiproses }}</div>
                    <p class="muted">Laporan dalam penanganan</p>
                </div>

                <div class="card">
                    <p class="muted">Laporan Selesai</p>
                    <div class="number">{{ $laporanSelesai }}</div>
                    <p class="muted">Laporan yang telah ditangani</p>
                </div>
            </div>

            <div class="card">
                <h2 class="section-title">Laporan Terbaru</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul Laporan</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
    @forelse ($laporans->take(5) as $laporan)
        <tr>
            <td>{{ $laporan->judul }}</td>
            <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
            <td>{{ $laporan->kategori }}</td>
            <td>
                <span class="status">{{ $laporan->status }}</span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" style="text-align: center;">
                Belum ada laporan
            </td>
        </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

</body>
</html>
