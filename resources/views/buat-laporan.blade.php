
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan | LaporKampus</title>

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
            min-height: 100vh;
        }

        header {
            background: #142747;
            color: white;
            padding: 22px 6%;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logo span {
            color: #60a5fa;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            color: #2563eb;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 8px 25px #0f172a08;
        }

        h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 22px;
            background: white;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }

        .info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            padding: 16px;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 14px 22px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .cancel {
            display: inline-block;
            margin-left: 12px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 22px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">Lapor<span>Kampus</span></div>
    </header>

    <main class="container">
        <a href="/dashboard" class="back">
            ← Kembali ke Dashboard
        </a>

        <section class="card">
            <h1>Buat Laporan Keluhan</h1>
            <p class="subtitle">
                Sampaikan keluhan yang kamu temukan di lingkungan kampus.
                Isi informasi dengan jelas agar laporan mudah ditindaklanjuti.
            </p>

            <div class="info">
                <strong>Analisis AI</strong><br>
                Setelah laporan terhubung dengan sistem, AI akan membantu
                menyarankan kategori, prioritas, dan unit tujuan laporan.
            </div>

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="judul">Judul Laporan</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    placeholder="Contoh: AC ruang kelas tidak berfungsi"
                    required
                >

                <label for="kategori">Kategori Keluhan</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <option>Fasilitas Kampus</option>
                    <option>Akademik</option>
                    <option>Kebersihan</option>
                    <option>Pelayanan Administrasi</option>
                    <option>Teknologi dan Sistem Informasi</option>
                    <option>Lainnya</option>
                </select>
                
</select>

<label for="prioritas">Prioritas Laporan</label>
<select id="prioritas" name="prioritas" required>
    <option value="">Pilih prioritas</option>
    <option value="Rendah">Rendah</option>
    <option value="Sedang">Sedang</option>
    <option value="Tinggi">Tinggi</option>
</select>

<label for="lokasi">Lokasi Kejadian</label>


                
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    placeholder="Contoh: Gedung A, ruang 203"
                    required
                >

                <label for="deskripsi">Deskripsi Keluhan</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    placeholder="Jelaskan keluhan secara lengkap..."
                    required
                ></textarea>
                
<label for="bukti">Bukti Keluhan (Foto)</label>
<input
    type="file"
    id="bukti"
    name="bukti"
    accept="image/jpeg,image/png,image/jpg"
>
<p style="font-size: 12px; color: #666;">
    Format yang diperbolehkan: JPG, JPEG, atau PNG.
</p>


                <button type="submit">Kirim Laporan</button>
                <a href="/dashboard" class="cancel">Batal</a>
            </form>
        </section>
    </main>

</body>
</html>
