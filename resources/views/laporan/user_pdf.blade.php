<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data User - BookVerse</title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a1a;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #059669;
            padding-bottom: 15px;
        }
        .header .logo {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
            background: linear-gradient(135deg, #059669, #0891b2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #059669;
            font-weight: 700;
        }
        .header .tagline {
            font-size: 10px;
            color: #64748b;
            font-style: italic;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: 100%;
        }
        .info td {
            padding: 5px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table.data th,
        table.data td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table.data th {
            background-color: #059669;
            color: white;
            font-weight: bold;
        }
        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-admin {
            background-color: #dc2626;
            color: white;
        }
        .badge-petugas {
            background-color: #2563eb;
            color: white;
        }
        .badge-user {
            background-color: #059669;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">BookVerse</div>
        <div class="tagline">Your Digital Reading Universe</div>
        <h2>LAPORAN DATA USER</h2>
    </div>

    <div class="info">
        <table>
            <tr>
                <td width="150"><strong>Tanggal Cetak</strong></td>
                <td>: {{ date('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Total User</strong></td>
                <td>: {{ $totalUser }} user</td>
            </tr>
            <tr>
                <td><strong>Total Admin</strong></td>
                <td>: {{ $totalAdmin }} admin</td>
            </tr>
            <tr>
                <td><strong>Total Petugas</strong></td>
                <td>: {{ $totalPetugas }} petugas</td>
            </tr>
            <tr>
                <td><strong>Total User Biasa</strong></td>
                <td>: {{ $totalUserBiasa }} user</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama</th>
                <th width="30%">Email</th>
                <th width="15%">Role</th>
                <th width="25%">Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @if($user->role === 'admin')
                        <span class="badge badge-admin">ADMIN</span>
                    @elseif($user->role === 'petugas')
                        <span class="badge badge-petugas">PETUGAS</span>
                    @else
                        <span class="badge badge-user">USER</span>
                    @endif
                </td>
                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }} | BookVerse - Your Digital Reading Universe</p>
    </div>
</body>
</html>