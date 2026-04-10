@extends('layouts.app')

@section('title', 'Daftar Arsip Pengaliran')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0 page-title">Daftar Arsip Pengaliran</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('pengaliran.cursor') }}" class="btn btn-pdam-outline">Navigasi Data</a>
        <a href="{{ route('pengaliran.create') }}" class="btn btn-pdam">+ Tambah Data</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('pengaliran.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Cari (No. Pelanggan / Nama)</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Petugas</label>
                <select name="petugas" class="form-select form-select-sm">
                    <option value="">Semua petugas</option>
                    @foreach(\App\Models\Pengaliran::PETUGAS_OPTIONS as $value => $label)
                    <option value="{{ $value }}" {{ request('petugas') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Filter Cepat Petugas</label>
                <div class="d-flex gap-1">
                    <a href="{{ route('pengaliran.index', ['petugas' => 'HOL']) }}" class="btn btn-sm btn-outline-secondary {{ request('petugas') === 'HOL' ? 'active' : '' }}">HOL</a>
                    <a href="{{ route('pengaliran.index', ['petugas' => 'IRM']) }}" class="btn btn-sm btn-outline-secondary {{ request('petugas') === 'IRM' ? 'active' : '' }}">IRM</a>
                    <a href="{{ route('pengaliran.index', ['petugas' => 'DAL']) }}" class="btn btn-sm btn-outline-secondary {{ request('petugas') === 'DAL' ? 'active' : '' }}">DAL</a>
                    <a href="{{ route('pengaliran.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Keluhan</label>
                <select name="keluhan" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach(\App\Models\Pengaliran::KELUHAN_OPTIONS as $value => $label)
                    <option value="{{ $value }}" {{ request('keluhan') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control form-control-sm" value="{{ request('tanggal_awal') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control form-control-sm" value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Urutkan</label>
                <select name="sort" class="form-select form-select-sm">
                    <option value="tanggal_order" {{ request('sort') == 'tanggal_order' ? 'selected' : '' }}>Tanggal Order</option>
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Tanggal Input</option>
                    <option value="nomor_pelanggan" {{ request('sort') == 'nomor_pelanggan' ? 'selected' : '' }}>Nomor Pelanggan</option>
                    <option value="nama" {{ request('sort') == 'nama' ? 'selected' : '' }}>Nama</option>
                    <option value="keluhan" {{ request('sort') == 'keluhan' ? 'selected' : '' }}>Keluhan</option>
                    <option value="petugas" {{ request('sort') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>
            <div class="col-md-1">
                <select name="dir" class="form-select form-select-sm">
                    <option value="asc" {{ request('dir', 'asc') == 'asc' ? 'selected' : '' }}>Awal</option>
                    <option value="desc" {{ request('dir', 'asc') == 'desc' ? 'selected' : '' }}>Akhir</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-pdam btn-sm w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header card-header-pdam d-flex justify-content-between align-items-center">
        <span>Data Pengaliran</span>
        <span class="small">{{ $pengalirans->total() }} record</span>
    </div>
    <div class="card-body p-0">
        <div class="table-wrapper-modern table-responsive table-responsive-custom">
            <table class="table table-pdam table-hover mb-0">
                <thead class="sticky-top">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Order</th>
                        <th>No. Pelanggan</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Keluhan</th>
                        <th>Realisasi</th>
                        <th>Petugas</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengalirans as $p)
                    <tr>
                        <td>{{ $pengalirans->firstItem() + $loop->index }}</td>
                        <td>{{ $p->tanggal_order?->format('d/m/Y') }}</td>
                        <td>{{ $p->nomor_pelanggan }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($p->alamat, 25) }}</td>
                        <td>{{ $p->keluhan_label }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($p->realisasi, 15) ?: '-' }}</td>
                        <td>{{ $p->petugas }}</td>
                        <td>
                            <a href="{{ route('pengaliran.pdf.single', $p) }}" class="btn btn-sm btn-outline-secondary" title="PDF">PDF</a>
                            <a href="{{ route('pengaliran.edit', $p) }}" class="btn btn-sm btn-pdam">Edit</a>
                            <form action="{{ route('pengaliran.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Belum ada data pengaliran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengalirans->hasPages() || $pengalirans->total() > 20)
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="text-muted">
                Menampilkan {{ $pengalirans->firstItem() ?? 0 }} sampai {{ $pengalirans->lastItem() ?? 0 }} dari {{ $pengalirans->total() }} data
                @if(request('petugas'))
                    <span class="badge bg-primary ms-1">Petugas: {{ request('petugas') }}</span>
                @endif
            </div>
            <div class="d-flex gap-2">
                @if($pengalirans->currentPage() > 1)
                    <a href="{{ $pengalirans->previousPageUrl() }}" class="btn btn-pdam">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                @else
                    <button type="button" class="btn btn-secondary" disabled>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                @endif
                
                @if($pengalirans->hasMorePages())
                    <a href="{{ $pengalirans->nextPageUrl() }}" class="btn btn-pdam">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button type="button" class="btn btn-secondary" disabled>
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
        <div class="text-center mt-3">
            <span class="badge bg-primary fs-6">Halaman {{ $pengalirans->currentPage() }} dari {{ $pengalirans->lastPage() }}</span>
        </div>
    </div>
    @endif
</div>
@endsection
