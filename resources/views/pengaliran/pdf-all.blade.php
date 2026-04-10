<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Semua Data Pengaliran - PDAM Tirta Pakuan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #005B96; }
        .logo { margin: 0 auto 6px; }
        .logo img { width: 45px; height: 45px; object-fit: contain; }
        .company { font-size: 14px; font-weight: bold; color: #005B96; }
        .sub { font-size: 9px; color: #666; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th { background: #005B96; color: #fff; padding: 5px 6px; text-align: left; font-size: 8px; }
        table.data td { padding: 4px 6px; border: 1px solid #ddd; }
        table.data tr:nth-child(even) { background: #f8f9fa; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8px; color: #666; text-align: center; padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><img src="{{ public_path('images/logo-pdam.png') }}" alt="PDAM Tirta Pakuan" /></div>
        <div class="company">PDAM TIRTA PAKUAN</div>
        <div class="sub">Laporan Arsip Data Pengaliran (Semua Data)</div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Order</th>
                <th>No. Pelanggan</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Keluhan</th>
                <th>Realisasi</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengalirans as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->tanggal_order?->format('d/m/Y') }}</td>
                <td>{{ $p->nomor_pelanggan }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ \Illuminate\Support\Str::limit($p->alamat, 25) }}</td>
                <td>{{ $p->keluhan_label }}</td>
                <td>{{ $p->realisasi ? \Illuminate\Support\Str::limit($p->realisasi, 20) : '-' }}</td>
                <td>{{ $p->petugas }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | PDAM Tirta Pakuan - Total: {{ $pengalirans->count() }} record
    </div>
</body>
</html>
