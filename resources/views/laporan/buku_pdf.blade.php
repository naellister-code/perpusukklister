<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Buku - BookVerse</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #059669;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #059669;
            font-size: 24px;
            font-weight: bold;
        }
        .header h3 {
            margin: 5px 0;
            color: #0891b2;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 11px;
        }
        .info {
            margin: 20px 0;
            padding: 15px;
            background: #f0fdf4;
            border-left: 4px solid #059669;
        }
        table { 
            width:100%; 
            border-collapse: collapse; 
            margin-top:20px; 
        }
        th, td { 
            border:1px solid #d1d5db; 
            padding:10px;
            text-align: left;
        }
        th {
            background: #059669;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>BOOKVERSE</h2>
    <h3>LAPORAN DATA BUKU</h3>
    <p>Your Digital Reading Universe</p>
</div>

<div class="info">
    <p><strong>Total Buku:</strong> {{ $totalBuku }} buku</p>
    <p><strong>Total Kategori:</strong> {{ $totalKategori }} kategori</p>
    <p><strong>Total Stok:</strong> {{ $totalStok }} unit</p>
    <p><strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB</p>
</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="35%">Judul</th>
            <th width="25%">Penulis</th>
            <th width="25%">Kategori</th>
            <th width="10%">Stok</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $b)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $b->judul }}</td>
            <td>{{ $b->penulis }}</td>
            <td>
                @if($b->kategoris && $b->kategoris->count() > 0)
                    {{ $b->kategoris->pluck('nama')->join(', ') }}
                @else
                    -
                @endif
            </td>
            <td style="text-align: center;">{{ $b->stok ?? 0 }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>© 2026 BookVerse - Made with 💚 for book lovers</p>
</div>

</body>
</html>
