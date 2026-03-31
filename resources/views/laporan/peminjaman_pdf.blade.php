<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman - BookVerse</title>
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
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-dipinjam {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-kembali {
            background: #d1fae5;
            color: #065f46;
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
    <h3>LAPORAN PEMINJAMAN BUKU</h3>
    <p>Your Digital Reading Universe</p>
</div>

<div class="info">
    <p><strong>Total Peminjaman:</strong> {{ $totalPinjam }} transaksi</p>
    <p><strong>Sedang Dipinjam:</strong> {{ $sedangDipinjam }} buku</p>
    <p><strong>Pending:</strong> {{ $pending }} permintaan</p>
    <p><strong>Ditolak:</strong> {{ $ditolak }} permintaan</p>
    <p><strong>Dikembalikan:</strong> {{ $dikembalikan }} buku</p>
    <p><strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB</p>
</div>

<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="20%">User</th>
            <th width="30%">Buku</th>
            <th width="15%">Tanggal Pinjam</th>
            <th width="15%">Tanggal Kembali</th>
            <th width="15%">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peminjaman as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->user->name ?? '-' }}</td>
            <td>{{ $p->book->judul ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d M Y') }}</td>
            <td>{{ $p->tanggal_pengembalian ? \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d M Y') : '-' }}</td>
            <td>
                @if($p->status_peminjaman == 'Pending')
                    <span class="badge" style="background: #dbeafe; color: #1e40af;">Pending</span>
                @elseif($p->status_peminjaman == 'Dipinjam')
                    <span class="badge badge-dipinjam">Dipinjam</span>
                @elseif($p->status_peminjaman == 'Ditolak')
                    <span class="badge" style="background: #fee2e2; color: #991b1b;">Ditolak</span>
                @else
                    <span class="badge badge-kembali">Dikembalikan</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>© 2026 BookVerse - Made with 💚 for book lovers</p>
</div>

</body>
</html>
