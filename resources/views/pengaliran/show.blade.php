@extends('layouts.app')

@section('title', 'Detail Pengaliran')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0" style="color: var(--pdam-primary);">Detail Data Pengaliran</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('pengaliran.pdf.single', $pengaliran) }}" class="btn btn-pdam">Cetak PDF</a>
        <a href="{{ route('pengaliran.edit', $pengaliran) }}" class="btn btn-pdam-outline">Edit</a>
        <a href="{{ route('pengaliran.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-header card-header-pdam">Record #{{ $pengaliran->id }}</div>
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
    </div>
</div>
@endsection
