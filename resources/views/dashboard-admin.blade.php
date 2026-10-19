
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LaporKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fb;
            color: #243047;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #142747;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 12px;
            color: #bdcbe0;
            margin-bottom: 38px;
        }

        .menu-label {
            font-size: 11px;
            color: #9eafc9;
            margin: 22px 10px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            padding: 13px 12px;
            margin-bottom: 7px;
            color: #dce5f3;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .topbar p {
            color: #718096;
            font-size: 14px;
        }

        .admin-badge {
            background: white;
            border: 1px solid #e0e7f0;
            padding: 11px 15px;
            border-radius: 10px;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e6ebf2;
            border-radius: 13px;
            padding: 22px;
        }

        .stat-card p {
            font-size: 13px;
            color: #718096;
            margin-bottom: 13px;
        }

        .stat-card h2 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .stat-card small {
            color: #718096;
            font-size: 12px;
        }

        .panel {
            background: white;
            border: 1px solid #e6ebf2;
            border-radius: 13px;
            padding: 24px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .panel-header h2 {
            font-size: 18px;
        }

        .panel-header a {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 650px;
        }

        th {
            background: #f7f9fc;
            color: #718096;
            font-size: 12px;
            font-weight: 600;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
        }

        td {
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .new {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .process {
            background: #fef3c7;
            color: #92400e;
        }

        .done {
            background: #dcfce7;
            color: #166534;
        }

        .priority {
            color: #dc2626;
            font-weight: bold;
        }

        .action {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px 14px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
        

.logout-button {
    display: block;
    width: 100%;
    padding: 13px 12px;
    margin-bottom: 7px;
    background: transparent;
    border: none;
    border-radius: 8px;
    color: #dce5f3;
    text-decoration: none;
    font-size: 14px;
    font-family: inherit;
    text-align: left;
    cursor: pointer;
}

.logout-button:hover {
    background: #2563eb;
    color: white;
}


    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">LaporKampus</div>
        <div class="subtitle">Sistem Pelaporan Keluhan Mahasiswa</div>

        <div class="menu-label">Menu Admin</div>

        <nav class="menu">
            <a href="/dashboard-admin" class="active">Dashboard</a>
            <a href="/admin/laporan">Daftar Laporan</a>
            <form action="{{ route('logout-admin') }}" method="POST">
    @csrf
    <button type="submit" class="logout-button">Keluar</button>
</form>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang! Pantau dan kelola laporan mahasiswa di sini.</p>
            </div>

            <div class="admin-badge">Administrator</div>
        </header>

        <section class="stats">
            <div class="stat-card">
                <p>Total Laporan</p>
                <h2>128</h2>
                <small>Seluruh laporan masuk</small>
            </div>

            <div class="stat-card">
                <p>Laporan Baru</p>
                <h2>24</h2>
                <small>Menunggu pemeriksaan</small>
            </div>

            <div class="stat-card">
                <p>Sedang Diproses</p>
                <h2>36</h2>
                <small>Dalam penanganan</small>
            </div>

            <div class="stat-card">
                <p>Selesai</p>
                <h2>68</h2>
                <small>Laporan telah ditangani</small>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h2>Laporan Terbaru</h2>
                <a href="/admin/laporan">Lihat Semua &rarr;</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul Laporan</th>
                            <th>Kategori</th>
                            <th>Prioritas AI</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>LP-001</td>
                            <td>Wi-Fi gedung sering terputus</td>
                            <td>Fasilitas</td>
                            <td class="priority">Tinggi</td>
                            <td><span class="status new">Baru</span></td>
                            <td><a class="action" href="/admin/laporan/detail">Lihat</a></td>
                        </tr>

                        <tr>
                            <td>LP-002</td>
                            <td>Proyektor ruang kelas tidak berfungsi</td>
                            <td>Akademik</td>
                            <td>Sedang</td>
                            <td><span class="status process">Diproses</span></td>
                            <td><a class="action" href="/admin/laporan/detail">Lihat</a></td>
                        </tr>

                        <tr>
                            <td>LP-003</td>
                            <td>Lampu koridor mati</td>
                            <td>Fasilitas</td>
                            <td>Rendah</td>
                            <td><span class="status done">Selesai</span></td>
                            <td><a class="action" href="/admin/laporan/detail">Lihat</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>
</body>
</html>
