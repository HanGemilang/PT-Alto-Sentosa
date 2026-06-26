<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel - PT Alto Sentosa</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #122a46;
            padding-bottom: 20px;
        }
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #122a46;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        .sub-text {
            font-size: 10px;
            color: #3bb2eb;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 5px 0 0 0;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #122a46;
            text-transform: uppercase;
        }
        .meta {
            margin-bottom: 20px;
            font-size: 11px;
        }
        .meta table {
            width: 100%;
        }
        .meta td {
            padding: 2px 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table.data-table th {
            background-color: #122a46;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #aaa;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- HEADER / KOP SURAT -->
    <div class="header">
        <h1 class="logo-text">PT ALTO SENTOSA</h1>
        <p class="sub-text">Industrial Automation, Power and Repair</p>
    </div>

    <!-- LAPORAN TITLE -->
    <div class="title">LAPORAN DATA ARTIKEL & BERITA</div>

    <!-- META DATA LAPORAN -->
    <div class="meta">
        <table>
            <tr>
                <td style="width: 15%;"><strong>Dicetak Oleh:</strong></td>
                <td>{{ session('admin_name', 'Administrator') }}</td>
                <td style="text-align: right; width: 30%;"><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>Total Data:</strong></td>
                <td>{{ count($articles) }} Artikel</td>
                <td></td>
            </tr>
        </table>
    </div>

    <!-- DATA TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Judul Artikel</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 30%;">Ringkasan</th>
                <th style="width: 15%;">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $index => $article)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $article->title }}</strong></td>
                    <td>{{ $article->kategori }}</td>
                    <td>{{ Str::limit($article->description, 100) }}</td>
                    <td>{{ $article->created_at ? $article->created_at->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #999;">Tidak ada data artikel.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER PDF -->
    <div class="footer">
        Laporan ini digenerate secara otomatis oleh Sistem CMS PT Alto Sentosa &copy; {{ date('Y') }}.
    </div>

</body>
</html>
