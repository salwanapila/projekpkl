@extends('layouts.app')

@section('title', 'Navigasi Data')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0" style="color: var(--pdam-primary);">Navigasi Data</h1>
    <a href="{{ route('pengaliran.index') }}" class="btn btn-pdam-outline">Kembali ke Daftar</a>
</div>

@if($pengaliran)
<div class="card mb-3">
    <div class="card-header card-header-pdam d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Record {{ $current }} dari {{ $total }}</span>
        <div class="d-flex gap-2">
            @if($current > 1)
                <a href="{{ route('pengaliran.cursor', ['pos' => $current - 1]) }}" class="btn btn-sm btn-pdam">Previous</a>
            @else
                <button type="button" class="btn btn-sm btn-secondary" disabled>Previous</button>
            @endif
            @if($current < $total)
                <a href="{{ route('pengaliran.cursor', ['pos' => $current + 1]) }}" class="btn btn-sm btn-pdam">Next</a>
            @else
                <button type="button" class="btn btn-sm btn-secondary" disabled>Next</button>
            @endif
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">No</dt>
            <dd class="col-sm-9">{{ $pengaliran->id }}</dd>
            <dt class="col-sm-3">Tanggal Order</dt>
            <dd class="col-sm-9">{{ $pengaliran->tanggal_order?->format('d F Y') }}</dd>
            <dt class="col-sm-3">Nomor Pelanggan</dt>
            <dd class="col-sm-9">{{ $pengaliran->nomor_pelanggan }}</dd>
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $pengaliran->nama }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $pengaliran->alamat }}</dd>
            <dt class="col-sm-3">Keluhan</dt>
            <dd class="col-sm-9">{{ $pengaliran->keluhan_label }}</dd>
            <dt class="col-sm-3">Realisasi</dt>
            <dd class="col-sm-9">{{ $pengaliran->realisasi ?: '-' }}</dd>
            <dt class="col-sm-3">Petugas</dt>
            <dd class="col-sm-9">{{ $pengaliran->petugas }}</dd>
        </dl>
        <hr>
        <a href="{{ route('pengaliran.pdf.single', $pengaliran) }}" class="btn btn-pdam">Cetak PDF</a>
        <a href="{{ route('pengaliran.edit', $pengaliran) }}" class="btn btn-pdam-outline">Edit</a>
    </div>
</div>

<nav class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        @if($current > 1)
            <a href="{{ route('pengaliran.cursor', ['pos' => 1]) }}" class="btn btn-outline-secondary btn-sm">Pertama</a>
            <a href="{{ route('pengaliran.cursor', ['pos' => $current - 1]) }}" class="btn btn-outline-secondary btn-sm">Sebelumnya</a>
        @endif
    </div>
    <span class="text-muted">Halaman {{ $current }} / {{ $total }}</span>
    <div>
        @if($current < $total)
            <a href="{{ route('pengaliran.cursor', ['pos' => $current + 1]) }}" class="btn btn-outline-secondary btn-sm">Selanjutnya</a>
            <a href="{{ route('pengaliran.cursor', ['pos' => $total]) }}" class="btn btn-outline-secondary btn-sm">Terakhir</a>
        @endif
    </div>
</nav>
@else
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <p class="mb-0">Belum ada data pengaliran. <a href="{{ route('pengaliran.create') }}">Tambah data</a> terlebih dahulu.</p>
    </div>
</div>
@endif
@endsection
