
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
            line-height: 1.5;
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

        select, textarea {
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
        <div class="subtitle">Sistem Pelaporan Keluhan Mahasiswa</div>

        <div class="menu-label">Menu Admin</div>

        <nav class="menu">
            <a href="/dashboard-admin">Dashboard</a>
            <a href="/admin/laporan" class="active">Daftar Laporan</a>
            <a href="/login-admin">Keluar</a>
        </nav>
    </aside>

    <main class="main">
        <header class="topbar">
            <a class="back" href="/admin/laporan">&larr; Kembali ke Daftar Laporan</a>

            <h1>Detail Laporan</h1>
            <p class="muted">
                Periksa informasi keluhan dan tentukan tindak lanjut laporan.
            </p>
        </header>

        <div class="content">

            <div>
                <section class="panel">
                    <span class="report-code">LP-001</span>
                    <h2>Wi-Fi Gedung Sering Terputus</h2>

                    <div class="field">
                        <label>Nama Pelapor</label>
                        <p>Mahasiswa Contoh</p>
                    </div>

                    <div class="field">
                        <label>NIM</label>
                        <p>20260001</p>
                    </div>

                    <div class="field">
                        <label>Tanggal Laporan</label>
                        <p>13 Oktober 2026</p>
                    </div>

                    <div class="field">
                        <label>Kategori Laporan</label>
                        <p>Fasilitas</p>
                    </div>

                    <div class="field">
                        <label>Lokasi</label>
                        <p>Gedung Perkuliahan, Lantai 2</p>
                    </div>

                    <div class="field">
                        <label>Deskripsi Keluhan</label>
                        <p>
                            Koneksi Wi-Fi di lantai 2 sering terputus ketika
                            digunakan untuk mengakses materi kuliah dan
                            mengerjakan tugas. Kondisi ini mengganggu kegiatan
                            belajar mahasiswa.
                        </p>
                    </div>
                </section>

                <section class="panel">
                    <h2>Riwayat Penanganan</h2>

                    <div class="timeline">
                        <div class="timeline-item">
                            <strong>Laporan dibuat</strong>
                            <p class="muted">Laporan diterima oleh sistem.</p>
                        </div>

                        <div class="timeline-item">
                            <strong>Menunggu pemeriksaan</strong>
                            <p class="muted">Admin belum memperbarui status.</p>
                        </div>
                    </div>
                </section>
            </div>

            <div>
                <section class="panel">
                    <h2>Analisis AI</h2>

                    <div class="ai-note">
                        <strong>Rekomendasi kategori:</strong><br>
                        Fasilitas
                        <br><br>
                        <strong>Alasan:</strong><br>
                        Isi laporan berkaitan dengan gangguan koneksi jaringan
                        di lingkungan kampus.
                    </div>

                    <div class="field">
                        <label>Rekomendasi Prioritas AI</label>
                        <p><span class="priority">Tinggi</span></p>
                    </div>

                    <p class="muted">
                        Hasil di atas merupakan contoh rekomendasi, bukan
                        hasil analisis AI yang sudah terhubung.
                    </p>
                </section>

                <section class="panel">
                    <h2>Tindak Lanjut Admin</h2>

                    <form id="statusForm">
                        <div class="field">
                            <label for="status">Status Laporan</label>

                            <select id="status" required>
                                <option value="Baru">Baru</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="catatan">Catatan Admin</label>

                            <textarea id="catatan"
                                placeholder="Tuliskan catatan tindak lanjut..."></textarea>
                        </div>

                        <button class="button" type="submit">
                            Simpan Perubahan
                        </button>

                        <div class="notice" id="notice">
                            Perubahan contoh berhasil ditampilkan.
                            Data belum disimpan ke database.
                        </div>
                    </form>
                </section>
            </div>

        </div>
    </main>
</div>

<script>
    document.getElementById('statusForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const status = document.getElementById('status').value;
        const catatan = document.getElementById('catatan').value;
        const notice = document.getElementById('notice');

        notice.textContent =
            'Status contoh diubah menjadi "' + status +
            '". Catatan: ' + (catatan || 'Tidak ada catatan') +
            '. Perubahan belum disimpan ke database.';

        notice.style.display = 'block';
    });
</script>

</body>
</html>
