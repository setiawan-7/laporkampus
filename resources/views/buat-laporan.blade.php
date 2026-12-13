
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

        input,
        select,
        textarea {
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

        input:focus,
        select:focus,
        textarea:focus {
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

        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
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
                AI dapat membantu menentukan kategori, prioritas, dan unit tujuan
                berdasarkan deskripsi keluhan yang kamu tulis. Hasil rekomendasi
                tetap bisa kamu ubah sebelum laporan dikirim.
            </div>

            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if ($errors->has('bukti'))
                    <p style="color: red; font-size: 13px; margin-bottom: 15px;">
                        {{ $errors->first('bukti') }}
                    </p>
                @endif

                <!-- Judul Laporan -->
                <label for="judul">Judul Laporan</label>
                <input
                    type="text"
                    id="judul"
                    name="judul"
                    placeholder="Contoh: AC ruang kelas tidak berfungsi"
                    required>

                <!-- Deskripsi Keluhan -->
                <label for="deskripsi">Deskripsi Keluhan</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    placeholder="Jelaskan keluhan secara lengkap..."
                    required></textarea>

                <!-- Analisis AI Gabungan -->
                <button type="button" id="btn-analisis-ai">
                    Analisis Laporan dengan AI
                </button>

                <p
                    id="hasil-ai-gabungan"
                    style="font-size: 13px; margin-top: 12px; margin-bottom: 22px; color: #64748b;">
                </p>

                <!-- Kategori Keluhan -->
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

                <!-- Prioritas Laporan -->
                <label for="prioritas">Prioritas Laporan</label>
                <select id="prioritas" name="prioritas" required>
                    <option value="">Pilih prioritas</option>
                    <option value="Rendah">Rendah</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Tinggi">Tinggi</option>
                </select>

                <!-- Unit Tujuan -->
                <label for="unit_tujuan">Unit Tujuan</label>
                <select id="unit_tujuan" name="unit_tujuan" required>
                    <option value="">Pilih unit tujuan</option>
                    <option value="Sarana dan Prasarana">Sarana dan Prasarana</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Teknologi Informasi">Teknologi Informasi</option>
                    <option value="Administrasi">Administrasi</option>
                    <option value="Kebersihan dan Lingkungan">Kebersihan dan Lingkungan</option>
                </select>

                <!-- Lokasi Kejadian -->
                <label for="lokasi">Lokasi Kejadian</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    placeholder="Contoh: Gedung A, ruang 203"
                    required>

                <!-- Bukti Foto -->
                <label for="bukti">Bukti Keluhan (Foto)</label>
                <input
                    type="file"
                    id="bukti"
                    name="bukti"
                    accept="image/jpeg,image/png,image/jpg">

                <p style="font-size: 12px; color: #666; margin-top: -12px; margin-bottom: 22px;">
                    Format yang diperbolehkan: JPG, JPEG, atau PNG.
                </p>

                <!-- Tombol Kirim -->
                <button type="submit">Kirim Laporan</button>
                <a href="/dashboard" class="cancel">Batal</a>

            </form>
        </section>
    </main>

    <script>
        const tombolAnalisis = document.getElementById('btn-analisis-ai');
        const deskripsi = document.getElementById('deskripsi');
        const kategori = document.getElementById('kategori');
        const prioritas = document.getElementById('prioritas');
        const unitTujuan = document.getElementById('unit_tujuan');
        const hasilAI = document.getElementById('hasil-ai-gabungan');

        tombolAnalisis.addEventListener('click', async function() {
            const teksDeskripsi = deskripsi.value.trim();

            if (teksDeskripsi.length < 10) {
                hasilAI.style.color = '#dc2626';
                hasilAI.textContent = 'Silakan isi deskripsi keluhan minimal 10 karakter terlebih dahulu.';
                deskripsi.focus();
                return;
            }

            tombolAnalisis.disabled = true;
            tombolAnalisis.textContent = 'AI sedang menganalisis...';

            hasilAI.style.color = '#64748b';
            hasilAI.textContent = 'Mohon tunggu, AI sedang menganalisis laporan.';

            try {
                const response = await fetch("{{ route('laporan.analisis-ai') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        deskripsi: teksDeskripsi
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'AI gagal menganalisis laporan.');
                }

                kategori.value = data.kategori;
                prioritas.value = data.prioritas;
                unitTujuan.value = data.unit_tujuan;

                hasilAI.style.color = '#15803d';
                hasilAI.textContent =
                    'Analisis AI berhasil! Kategori: ' + data.kategori +
                    ' | Prioritas: ' + data.prioritas +
                    ' | Unit Tujuan: ' + data.unit_tujuan;

            } catch (error) {
                hasilAI.style.color = '#dc2626';
                hasilAI.textContent = error.message;

            } finally {
                tombolAnalisis.disabled = false;
                tombolAnalisis.textContent = 'Analisis Laporan dengan AI';
            }
        });
    </script>

</body>

</html>
