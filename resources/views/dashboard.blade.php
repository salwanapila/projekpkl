@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0 page-title">Dashboard</h1>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 modern-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-2">Total Data Pengaliran</h6>
                        <h2 class="mb-0 fw-bold" style="color: var(--pdam-primary);">{{ $totalPengaliran ?? 0 }}</h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-database text-primary"></i>
                    </div>
                </div>
                <a href="{{ route('pengaliran.index') }}" class="btn btn-sm btn-pdam mt-2">Lihat Daftar</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 modern-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-2">Navigasi Data</h6>
                        <p class="mb-2 small text-muted">Lihat data satu per satu</p>
                    </div>
                    <div class="stat-icon bg-secondary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-search text-secondary"></i>
                    </div>
                </div>
                <a href="{{ route('pengaliran.cursor') }}" class="btn btn-sm btn-pdam">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 modern-stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="text-muted text-uppercase small mb-2">Cetak PDF</h6>
                        <p class="mb-2 small text-muted">Cetak satu atau semua data</p>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-file-pdf text-success"></i>
                    </div>
                </div>
                <a href="{{ route('pengaliran.pdf-page') }}" class="btn btn-sm btn-pdam">Ke Halaman PDF</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 modern-action-card">
    <div class="card-header card-header-pdam">
        <div class="d-flex justify-content-between align-items-center">
            <span class="d-flex align-items-center gap-2">
                <i class="fas fa-bolt"></i>
                Aksi Cepat
            </span>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('pengaliran.create') }}" class="btn btn-pdam w-100 h-100 d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                    <i class="fas fa-plus-circle fa-2x"></i>
                    <span>Tambah Data Pengaliran</span>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('pengaliran.index') }}" class="btn btn-pdam-outline w-100 h-100 d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                    <i class="fas fa-list fa-2x"></i>
                    <span>Daftar Arsip</span>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('pengaliran.cursor') }}" class="btn btn-pdam-outline w-100 h-100 d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                    <i class="fas fa-compass fa-2x"></i>
                    <span>Navigasi Data</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
