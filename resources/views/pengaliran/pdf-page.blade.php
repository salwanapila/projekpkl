@extends('layouts.app')

@section('title', 'Cetak PDF')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0" style="color: var(--pdam-primary);">Cetak PDF</h1>
    <a href="{{ route('pengaliran.index') }}" class="btn btn-pdam-outline btn-sm">Kembali ke Arsip</a>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header card-header-pdam">Cetak Satu Record</div>
            <div class="card-body">
                <p class="text-muted small">Pilih record dari daftar lalu klik tombol PDF, atau gunakan navigasi data (satu per satu) dan cetak dari sana.</p>
                <a href="{{ route('pengaliran.index') }}" class="btn btn-pdam">Ke Daftar Data</a>
                <a href="{{ route('pengaliran.cursor') }}" class="btn btn-pdam-outline">Navigasi Data</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header card-header-pdam">Cetak Semua Data</div>
            <div class="card-body">
                <p class="text-muted small">Cetak semua data pengaliran ke PDF. Opsional: filter berdasarkan periode, petugas, atau keluhan.</p>
                <form action="{{ route('pengaliran.pdf.all') }}" method="GET" target="_blank" class="row g-2">
                    <div class="col-6">
                        <label class="form-label small">Tanggal Awal (opsional)</label>
                        <input type="date" name="tanggal_awal" class="form-control form-control-sm" value="{{ request('tanggal_awal') }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Tanggal Akhir (opsional)</label>
                        <input type="date" name="tanggal_akhir" class="form-control form-control-sm" value="{{ request('tanggal_akhir') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Petugas (opsional)</label>
                        <select name="petugas" class="form-select form-select-sm">
                            <option value="">Semua petugas</option>
                            @foreach(\App\Models\Pengaliran::PETUGAS_OPTIONS as $value => $label)
                            <option value="{{ $value }}" {{ request('petugas') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small">Keluhan (opsional)</label>
                        <select name="keluhan" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach(\App\Models\Pengaliran::KELUHAN_OPTIONS as $value => $label)
                            <option value="{{ $value }}" {{ request('keluhan') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-pdam">Cetak Semua ke PDF</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
