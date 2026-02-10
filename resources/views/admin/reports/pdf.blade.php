<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman Aset</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #eee; }
        .status-badge { font-weight: bold; }
        .footer { text-align: right; font-size: 9pt; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Peminjaman Aset</h2>
        <h3>MMTC Asset Lending</h3>
        <p>
            Periode: 
            {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} 
            s/d 
            {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pinjam</th>
                <th>Peminjam</th>
                <th>Aset</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Keperluan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $index => $loan)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $loan->kode_peminjaman }}</td>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->asset->nama_aset ?? 'Delete' }} ({{ $loan->asset->kode_aset ?? '-' }})</td>
                <td>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }} {{ $loan->jam_pinjam }}</td>
                <td>{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') . ' ' . $loan->jam_kembali : '-' }}</td>
                <td>{{ $loan->keterangan }}</td>
                <td><span class="status-badge">{{ $loan->status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i') }} oleh {{ auth()->check() ? auth()->user()->name : 'System' }}</p>
    </div>
</body>
</html>
