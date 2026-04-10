<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Pengaliran - PDAM Tirta Pakuan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #005B96; }
        .logo { margin: 0 auto 8px; }
        .logo img { width: 55px; height: 55px; object-fit: contain; }
        .company { font-size: 16px; font-weight: bold; color: #005B96; }
        .sub { font-size: 10px; color: #666; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data th { background: #005B96; color: #fff; padding: 8px 10px; text-align: left; }
        table.data td { padding: 8px 10px; border-bottom: 1px solid #ddd; }
        table.data tr:nth-child(even) { background: #f8f9fa; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 9px; color: #666; text-align: center; padding: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo"><img src="{{ public_path('images/logo-pdam.png') }}" alt="PDAM Tirta Pakuan" /></div>
        <div class="company">PDAM TIRTA PAKUAN</div>
        <div class="sub">Arsip Data Pengaliran</div>
    </div>

    <table class="data">
        <tr><th width="35%">Field</th><th>Keterangan</th></tr>
        <tr><td><strong>No</strong></td><td>{{ $pengaliran->id }}</td></tr>
        <tr><td><strong>Tanggal Order</strong></td><td>{{ $pengaliran->tanggal_order?->format('d F Y') }}</td></tr>
        <tr><td><strong>Nomor Pelanggan</strong></td><td>{{ $pengaliran->nomor_pelanggan }}</td></tr>
        <tr><td><strong>Nama</strong></td><td>{{ $pengaliran->nama }}</td></tr>
        <tr><td><strong>Alamat</strong></td><td>{{ $pengaliran->alamat }}</td></tr>
        <tr><td><strong>Keluhan</strong></td><td>{{ $pengaliran->keluhan_label }}</td></tr>
        <tr><td><strong>Realisasi</strong></td><td>{{ $pengaliran->realisasi ?: '-' }}</td></tr>
        <tr><td><strong>Petugas</strong></td><td>{{ $pengaliran->petugas }}</td></tr>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i:s') }} | PDAM Tirta Pakuan - Arsip Pengaliran
    </div>
</body>
</html>
