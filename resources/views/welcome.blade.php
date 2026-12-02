
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaporKampus - Sistem Pengaduan Kampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #ffffff;
            color: #1e293b;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #1d4ed8;
        }

        .nav-button {
            background: #2563eb;
            color: white !important;
            padding: 11px 20px;
            border-radius: 7px;
        }

        .hero {
            padding: 100px 8%;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero-label {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 9px 15px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 22px;
            color: #172554;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            color: #64748b;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .hero-button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 14px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .hero-button:hover,
        .nav-button:hover {
            background: #1d4ed8;
        }

        .hero-visual {
            width: 380px;
            min-height: 280px;
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.10);
        }

        .visual-icon {
            width: 65px;
            height: 65px;
            background: #dbeafe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 30px;
            margin-bottom: 25px;
        }

        .hero-visual h3 {
            margin-bottom: 12px;
            color: #1e293b;
        }

        .hero-visual p {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .visual-line {
            height: 9px;
            background: #dbeafe;
            border-radius: 10px;
            margin-top: 12px;
        }

        section {
            padding: 80px 8%;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 45px;
        }

        .section-heading h2 {
            font-size: 32px;
            color: #172554;
            margin-bottom: 15px;
        }

        .section-heading p {
            color: #64748b;
            line-height: 1.7;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .feature-icon {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin-bottom: 12px;
            color: #1e293b;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
        }

        .steps {
            background: #f8fafc;
        }

        .step-list {
            max-width: 750px;
            margin: auto;
        }

        .step {
            display: flex;
            gap: 20px;
            margin-bottom: 28px;
            align-items: flex-start;
        }

        .step-number {
            min-width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .step h3 {
            margin-bottom: 8px;
        }

        .step p {
            color: #64748b;
            line-height: 1.7;
        }

        .cta {
            text-align: center;
            background: #1e40af;
            color: white;
        }

        .cta h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #dbeafe;
            margin-bottom: 28px;
            line-height: 1.7;
        }

        .cta a {
            display: inline-block;
            background: white;
            color: #1d4ed8;
            padding: 14px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            padding: 25px 8%;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 800px) {
            nav {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 12px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .hero {
                flex-direction: column;
                padding: 70px 6%;
                align-items: flex-start;
            }

            .hero h1 {
                font-size: 37px;
            }

            .hero-visual {
                width: 100%;
            }

            section {
                padding: 65px 6%;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .nav-links a:not(.nav-button) {
                display: none;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">LaporKampus.</div>

        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Fitur</a>
            <a href="{{ route('login') }}" class="nav-button">Masuk</a>
        </div>
    </nav>

    <div class="hero" id="beranda">
        <div class="hero-content">
            <span class="hero-label">Layanan Pengaduan Kampus Digital</span>

            <h1>
                Suarakan Aspirasi,
                <span>Wujudkan Kampus Lebih Baik.</span>
            </h1>

            <p>
                LaporKampus merupakan platform digital yang memudahkan
                mahasiswa dalam menyampaikan laporan dan pengaduan
                terkait lingkungan kampus secara praktis dan terorganisir.
            </p>

            <a href="{{ route('register') }}" class="hero-button">
                Mulai Buat Laporan
            </a>
        </div>

        <div class="hero-visual">
            <div class="visual-icon">✉</div>
            <h3>Sampaikan Laporan Anda</h3>
            <p>
                Kirimkan pengaduan dengan mudah dan pantau
                perkembangan penanganannya.
            </p>
            <div class="visual-line" style="width: 100%;"></div>
            <div class="visual-line" style="width: 75%;"></div>
            <div class="visual-line" style="width: 55%;"></div>
        </div>
    </div>

    <section id="tentang">
        <div class="section-heading">
            <h2>Tentang LaporKampus</h2>
            <p>
                LaporKampus hadir sebagai sarana komunikasi antara
                mahasiswa dan pihak kampus untuk membantu proses
                penyampaian serta penanganan pengaduan.
            </p>
        </div>
    </section>

    <section id="fitur" style="background: #f8fafc;">
        <div class="section-heading">
            <h2>Fitur Layanan</h2>
            <p>
                Beberapa fitur yang tersedia untuk mendukung
                proses pelaporan mahasiswa.
            </p>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">📝</div>
                <h3>Buat Laporan</h3>
                <p>
                    Mahasiswa dapat menyampaikan pengaduan
                    dengan mengisi informasi laporan dan
                    melampirkan bukti pendukung.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Riwayat Laporan</h3>
                <p>
                    Mahasiswa dapat melihat daftar laporan
                    yang pernah dikirimkan melalui sistem.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔍</div>
                <h3>Pantau Status</h3>
                <p>
                    Mahasiswa dapat mengetahui perkembangan
                    laporan berdasarkan status penanganannya.
                </p>
            </div>
        </div>
    </section>

    <section class="steps">
        <div class="section-heading">
            <h2>Bagaimana Cara Menggunakannya?</h2>
            <p>
                Ikuti beberapa langkah sederhana untuk
                menyampaikan pengaduan melalui LaporKampus.
            </p>
        </div>

        <div class="step-list">
            <div class="step">
                <div class="step-number">1</div>
                <div>
                    <h3>Buat Akun</h3>
                    <p>Daftarkan akun mahasiswa untuk menggunakan layanan LaporKampus.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div>
                    <h3>Kirim Laporan</h3>
                    <p>Isi informasi pengaduan sesuai permasalahan yang ingin disampaikan.</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div>
                    <h3>Pantau Perkembangan</h3>
                    <p>Lihat riwayat dan status laporan melalui halaman mahasiswa.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <h2>Mulai Sampaikan Aspirasi Anda</h2>
        <p>
            Jadikan LaporKampus sebagai sarana untuk menyampaikan
            pengaduan demi lingkungan kampus yang lebih baik.
        </p>

        <a href="{{ route('register') }}">Daftar Sekarang</a>
    </section>

    <footer>
        <p>© {{ date('Y') }} LaporKampus. Sistem Pengaduan Kampus Digital.</p>
    </footer>

</body>
</html>
