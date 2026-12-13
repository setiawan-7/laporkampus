
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan | LaporKampus</title>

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
        }

        header {
            background: #142747;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logo span {
            color: #60a5fa;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 28px;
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
            padding: 13px 17px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th, td {
            padding: 17px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            color: #64748b;
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: bold;
        }

        .process {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .done {
            background: #dcfce7;
            color: #166534;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #64748b;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #2563eb;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 20px;
            }

            .container {
                margin-top: 25px;
            }

            h1 {
                font-size: 24px;
            }

            .card {
                padding: 14px;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">Lapor<span>Kampus</span></div>
        <a href="/dashboard">Dashboard</a>
    </header>

    <main class="container">
        <a href="/dashboard" class="back">
            ← Kembali ke Dashboard
        </a>

        <div class="heading">
            <div>
                <h1>Riwayat Laporan</h1>
                <p class="muted">
                    Lihat laporan keluhan dan perkembangan penanganannya.
                </p>
            </div>

            <a href="/buat-laporan" class="button">
                + Buat Laporan
            </a>
        </div>

        <section class="card">
            <div class="table-wrap">
                
<table>
    <thead>
        <tr>
            <th>Judul Laporan</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Unit Tujuan</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Bukti Foto</th>
            <th>Catatan Admin</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($laporans as $laporan)
            <tr>
                <td>{{ $laporan->judul }}</td>
                <td>{{ $laporan->created_at->format('d/m/Y') }}</td>
                <td>{{ $laporan->kategori ?? '-' }}</td>
                <td>{{ $laporan->unit_tujuan ?? '-' }}</td>
                <td>{{ $laporan->prioritas ?? '-' }}</td>
                
<td>{{ $laporan->status }}</td>

<td>
    @if ($laporan->bukti)
    <a href="{{ route('laporan.bukti', $laporan->id) }}" target="_blank">
        <img
            src="{{ route('laporan.bukti', $laporan->id) }}"
            alt="Bukti Keluhan"
            style="width: 90px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;"
        >
    </a>
@else
    <span class="muted">Tidak ada foto</span>
@endif
</td>

<td>{{ $laporan->catatan ?: 'Belum ada catatan' }}</td>

<td>
    @if ($laporan->status === 'Menunggu')
        <form action="{{ route('laporan.batalkan', $laporan->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin membatalkan laporan ini?')">
            @csrf
            <button type="submit"
                    style="background: #dc2626; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">
                Batalkan
            </button>
        </form>
    @else
        <span class="muted">-</span>
    @endif
</td>


            </tr>
        @empty
            <tr>
                <td colspan="9" class="empty">
                    Belum ada laporan yang dikirim.<br>
                    Laporan kamu akan ditampilkan di sini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

            </div>
        </section>
    </main>

</body>
</html>
