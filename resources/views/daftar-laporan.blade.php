
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan - LaporKampus</title>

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

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            height: 100vh;
            background: #142747;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            align-self: flex-start;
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
            margin: 12px 10px 12px;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            flex-direction: column;
            flex: 1;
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

        /* TOMBOL LOGOUT */
        .logout-form {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            text-align: left;
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(248, 113, 113, 0.20);
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .logout-button:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(220, 38, 38, 0.20);
        }

        /* KONTEN UTAMA */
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
            margin-bottom: 28px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .description {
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

        .panel {
            background: white;
            border: 1px solid #e6ebf2;
            border-radius: 13px;
            padding: 24px;
        }

        .toolbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        input,
        select {
            padding: 11px 13px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-size: 13px;
            background: white;
            color: #243047;
        }

        input {
            flex: 1;
            min-width: 180px;
        }

        select {
            min-width: 150px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f7f9fc;
            color: #718096;
            font-size: 12px;
            font-weight: 600;
        }

        th,
        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
        }

        td {
            font-size: 13px;
        }

        .status,
        .priority {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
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

        .high {
            background: #fee2e2;
            color: #b91c1c;
        }

        .medium {
            background: #fef3c7;
            color: #92400e;
        }

        .low {
            background: #e0e7ff;
            color: #3730a3;
        }

        .action {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 8px 11px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
        }

        .count {
            color: #718096;
            font-size: 13px;
            margin-bottom: 18px;
        }

        
/* RESPONSIVE */
@media (max-width: 650px) {
    .layout {
        display: block;
    }

    .sidebar {
        width: 100%;
        height: auto;
        min-height: 0;
        position: static;
        padding: 18px 16px;
    }

    .brand {
        font-size: 20px;
        margin-bottom: 6px;
    }

    .subtitle {
        margin-bottom: 12px;
    }

    .menu-label {
        margin: 12px 8px 8px;
    }

    .menu {
        flex: initial;
    }

    .logout-form {
        margin-top: 10px;
        padding-top: 8px;
    }

    .main {
        padding: 18px 12px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }

    h1 {
        font-size: 22px;
    }

    .panel {
        padding: 14px;
    }

    .toolbar {
        flex-direction: column;
        gap: 10px;
    }

    input,
    select {
        width: 100%;
        min-width: 0;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    table {
        min-width: 780px;
    }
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
                <a href="/dashboard-admin">Dashboard</a>
                <a href="/admin/laporan" class="active">Daftar Laporan</a>

                <form action="{{ route('logout-admin') }}"
                      method="POST"
                      class="logout-form"
                      onsubmit="return confirm('Apakah kamu yakin ingin keluar dari akun admin?');">

                    @csrf

                    <button type="submit" class="logout-button">
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <div>
                    <h1>Daftar Laporan</h1>
                    <p class="description">
                        Periksa dan pantau seluruh laporan keluhan mahasiswa.
                    </p>
                </div>

                <div class="admin-badge">Administrator</div>
            </header>

            <section class="panel">

                <div class="toolbar">
                    <input
                        type="search"
                        id="search"
                        placeholder="Cari kode atau judul laporan...">

                    <select id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>

                    <select id="filterKategori">
                        <option value="">Semua Kategori</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Fasilitas Kampus">Fasilitas Kampus</option>
                        <option value="Kebersihan">Kebersihan</option>
                        <option value="Lainnya">Lainnya</option>
                        <option value="Teknologi dan Sistem Informasi">Teknologi dan Sistem Informasi</option>
                    </select>
                </div>

                <p class="count" id="count">Menampilkan 4 laporan contoh</p>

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

                        <tbody id="reportTable">
                            @forelse ($laporans as $laporan)
                                <tr>
                                    <td>LP-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}</td>

                                    <td>{{ $laporan->judul }}</td>

                                    <td>{{ $laporan->kategori ?? '-' }}</td>

                                    <td>
                                        @php
                                            $prioritas = $laporan->prioritas ?? 'Belum ditentukan';
                                            $kelasPrioritas = strtolower($prioritas);
                                        @endphp

                                        <span class="priority {{ $kelasPrioritas }}">
                                            {{ $prioritas }}
                                        </span>
                                    </td>

                                    <td>
                                        @php
                                            $status = $laporan->status ?? 'Menunggu';

                                            $kelasStatus = match ($status) {
                                                'Diproses' => 'process',
                                                'Selesai' => 'done',
                                                default => 'new',
                                            };
                                        @endphp

                                        <span class="status {{ $kelasStatus }}">
                                            {{ $status }}
                                        </span>
                                    </td>

                                    <td>
                                        <a class="action" href="/admin/laporan/detail?id={{ $laporan->id }}">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center;">
                                        Belum ada laporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>
        </main>
    </div>

    <script>
        const search = document.getElementById('search');
        const filterStatus = document.getElementById('filterStatus');
        const filterKategori = document.getElementById('filterKategori');

        const rows = [...document.querySelectorAll('#reportTable tr')]
            .filter(row => row.querySelectorAll('td').length === 6);

        const count = document.getElementById('count');

        function filterReports() {
            const keyword = search.value.toLowerCase().trim();
            const status = filterStatus.value;
            const kategori = filterKategori.value;

            let visible = 0;

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');

                const text = row.innerText.toLowerCase();
                const rowKategori = cells[2].innerText.trim();
                const rowStatus = cells[4].innerText.trim();

                const matches =
                    text.includes(keyword) &&
                    (!status || rowStatus === status) &&
                    (!kategori || rowKategori === kategori);

                row.style.display = matches ? '' : 'none';

                if (matches) {
                    visible++;
                }
            });

            count.textContent =
                `Menampilkan ${visible} dari ${rows.length} laporan`;
        }

        search.addEventListener('input', filterReports);
        filterStatus.addEventListener('change', filterReports);
        filterKategori.addEventListener('change', filterReports);

        filterReports();
    </script>

</body>
</html>
