
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - LaporKampus</title>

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
            overflow-y: auto;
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

        /* TOMBOL KELUAR */
        .menu form {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout-button {
            display: block;
            width: 100%;
            padding: 14px 16px;
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(248, 113, 113, 0.20);
            color: #fca5a5;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            text-align: left;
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
            margin-bottom: 25px;
        }

        .back {
            display: inline-block;
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .muted {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
        }

        .content {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(250px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid #e6ebf2;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 22px;
        }

        .field {
            margin-bottom: 21px;
        }

        .field label {
            display: block;
            color: #718096;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .field p {
            font-size: 14px;
            line-height: 1.7;
        }

        .report-code {
            display: inline-block;
            padding: 7px 10px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .priority {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .ai-note {
            padding: 15px;
            background: #eff6ff;
            border-radius: 9px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            font-size: 13px;
            background: white;
            color: #243047;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .button {
            border: none;
            border-radius: 8px;
            padding: 12px 16px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 14px;
        }

        .button:hover {
            background: #1d4ed8;
        }

        .notice {
            display: none;
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 15px;
            line-height: 1.5;
        }

        /* RIWAYAT PENANGANAN */
        .timeline {
            border-left: 2px solid #dbeafe;
            padding-left: 17px;
            margin-left: 5px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.6;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -24px;
            top: 5px;
            width: 10px;
            height: 10px;
            background: #2563eb;
            border-radius: 50%;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                height: auto;
                min-height: 0;
                position: static;
                overflow: visible;
            }

            .menu {
                flex: initial;
            }

            .menu a {
                display: inline-block;
                margin: 0 4px 4px 0;
                padding: 10px;
            }

            .menu form {
                margin-top: 10px;
                padding-top: 0;
            }

            .main {
                padding: 20px 14px;
            }
        }
    </style>
</head>

<body>

    <div class="layout">

        <aside class="sidebar">

            <div class="brand">LaporKampus</div>

            <div class="subtitle">
                Sistem Pelaporan Keluhan Mahasiswa
            </div>

            <div class="menu-label">Menu Admin</div>

            <nav class="menu">

                <a href="/dashboard-admin">
                    Dashboard
                </a>

                <a href="/admin/laporan" class="active">
                    Daftar Laporan
                </a>

                <form action="{{ route('logout-admin') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        Keluar
                    </button>
                </form>

            </nav>

        </aside>

        <main class="main">

            <header class="topbar">

                <a class="back" href="/admin/laporan">
                    &larr; Kembali ke Daftar Laporan
                </a>

                <h1>Detail Laporan</h1>

                <p class="muted">
                    Periksa informasi keluhan dan tentukan tindak lanjut laporan.
                </p>

            </header>

            <div class="content">

                <!-- INFORMASI LAPORAN -->
                <div>

                    <section class="panel">

                        <span class="report-code">
                            LP-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}
                        </span>

                        <h2>{{ $laporan->judul }}</h2>

                        <div class="field">
                            <label>Nama Pelapor</label>
                            <p>
                                {{ $laporan->user->name ?? 'Data Mahasiswa tidak tersedia' }}
                            </p>
                        </div>

                        <div class="field">
                            <label>Tanggal Laporan</label>
                            <p>
                                {{ $laporan->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="field">
                            <label>Kategori Laporan</label>
                            <p>{{ $laporan->kategori }}</p>
                        </div>

                        <div class="field">
                            <label>Lokasi</label>
                            <p>{{ $laporan->lokasi }}</p>
                        </div>

                        <div class="field">
                            <label>Deskripsi Keluhan</label>
                            <p>{{ $laporan->deskripsi }}</p>
                        </div>

                        @if ($laporan->bukti)

                            <div class="field">

                                <label>Bukti Keluhan</label>

                                <a href="{{ route('admin.laporan.bukti', $laporan->id) }}"
                                    target="_blank">

                                    <img
                                        src="{{ route('admin.laporan.bukti', $laporan->id) }}"
                                        alt="Bukti Keluhan"
                                        style="max-width: 100%; width: 400px; border-radius: 10px; border: 1px solid #e6ebf2;">

                                </a>

                            </div>

                        @else

                            <div class="field">
                                <label>Bukti Keluhan</label>
                                <p class="muted">
                                    Mahasiswa tidak melampirkan foto bukti.
                                </p>
                            </div>

                        @endif

                    </section>

                    <!-- RIWAYAT PENANGANAN -->
                    <section class="panel">

                        <h2>Riwayat Penanganan</h2>

                        <div class="timeline">

                            <div class="timeline-item">
                                <strong>Laporan dibuat</strong>
                                <p class="muted">
                                    Laporan diterima oleh sistem.
                                </p>
                            </div>

                            <div class="timeline-item">
                                <strong>Menunggu pemeriksaan</strong>
                                <p class="muted">
                                    Laporan tercatat dalam sistem.
                                </p>
                            </div>

                            @if (in_array($laporan->status, ['Diproses', 'Selesai']))

                                <div class="timeline-item">
                                    <strong>Diproses</strong>
                                    <p class="muted">
                                        Laporan sedang ditangani oleh admin.
                                    </p>
                                </div>

                            @endif

                            @if ($laporan->status === 'Selesai')

                                <div class="timeline-item">
                                    <strong>Laporan selesai</strong>
                                    <p class="muted">
                                        Laporan telah selesai ditangani.
                                    </p>
                                </div>

                            @endif

                            @if ($laporan->status === 'Dibatalkan')

                                <div class="timeline-item">
                                    <strong>Laporan dibatalkan</strong>
                                    <p class="muted">
                                        Laporan telah dibatalkan.
                                    </p>
                                </div>

                            @endif

                        </div>

                    </section>

                </div>

                <!-- KLASIFIKASI DAN TINDAK LANJUT -->
                <div>

                    <section class="panel">

                        <h2>Klasifikasi Laporan</h2>

                        <div class="field">
                            <label>Kategori Keluhan</label>
                            <p>{{ $laporan->kategori ?? '-' }}</p>
                        </div>

                        <div class="field">
                            <label>Prioritas Laporan</label>
                            <p>{{ $laporan->prioritas ?? '-' }}</p>
                        </div>

                        <div class="field">
                            <label>Unit Tujuan</label>
                            <p>{{ $laporan->unit_tujuan ?? '-' }}</p>
                        </div>

                        <p class="muted">
                            Informasi klasifikasi berdasarkan data laporan yang tersimpan di sistem.
                        </p>

                    </section>

                    <!-- TINDAK LANJUT ADMIN -->
                    <section class="panel">

                        <h2>Tindak Lanjut Admin</h2>

                        <form
                            id="statusForm"
                            action="{{ route('admin.laporan.status', $laporan->id) }}"
                            method="POST">

                            @csrf

                            <div class="field">

                                <label for="status">Status Laporan</label>

                                <select id="status" name="status" required>

                                    <option value="Menunggu"
                                        {{ $laporan->status === 'Menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="Diproses"
                                        {{ $laporan->status === 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $laporan->status === 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>

                                </select>

                            </div>

                            <div class="field">

                                <label for="catatan">Catatan Admin</label>

                                <textarea
                                    id="catatan"
                                    name="catatan"
                                    placeholder="Tuliskan catatan tindak lanjut...">{{ old('catatan', $laporan->catatan) }}</textarea>

                            </div>

                            <button class="button" type="submit">
                                Simpan Perubahan
                            </button>

                            @if (session('success'))

                                <div class="notice" style="display: block;">
                                    {{ session('success') }}
                                </div>

                            @endif

                        </form>

                    </section>

                </div>

            </div>

        </main>

    </div>

</body>

</html>
