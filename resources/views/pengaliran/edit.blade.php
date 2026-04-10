@extends('layouts.app')

@section('title', 'Edit Data Pengaliran')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h3 mb-0" style="color: var(--pdam-primary);">Edit Data Pengaliran</h1>
    <a href="{{ route('pengaliran.index') }}" class="btn btn-pdam-outline btn-sm">Kembali ke Daftar</a>
</div>

<div class="card">
    <div class="card-header card-header-pdam">Form Edit Data Pengaliran</div>
    <div class="card-body">
        <form action="{{ route('pengaliran.update', $pengaliran) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="tanggal_order" class="form-label">Tanggal Order <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('tanggal_order') is-invalid @enderror" id="tanggal_order" name="tanggal_order" value="{{ old('tanggal_order', $pengaliran->tanggal_order?->format('Y-m-d')) }}" required>
                    @error('tanggal_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="nomor_pelanggan" class="form-label">Nomor Pelanggan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nomor_pelanggan') is-invalid @enderror" id="nomor_pelanggan" name="nomor_pelanggan" value="{{ old('nomor_pelanggan', $pengaliran->nomor_pelanggan) }}" required>
                    @error('nomor_pelanggan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $pengaliran->nama) }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2" required>{{ old('alamat', $pengaliran->alamat) }}</textarea>
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach(\App\Models\Pengaliran::KELUHAN_OPTIONS as $value => $label)
                        <div class="form-check">
                            <input class="form-check-input @error('keluhan') is-invalid @enderror" type="radio" name="keluhan" id="keluhan_{{ $value }}" value="{{ $value }}" {{ old('keluhan', $pengaliran->keluhan) === $value ? 'checked' : '' }} required>
                            <label class="form-check-label" for="keluhan_{{ $value }}">{{ $label }}</label>
                        </div>
                        @endforeach
                    </div>
                    @error('keluhan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="realisasi" class="form-label">Realisasi</label>
                    <textarea class="form-control @error('realisasi') is-invalid @enderror" id="realisasi" name="realisasi" rows="2">{{ old('realisasi', $pengaliran->realisasi) }}</textarea>
                    @error('realisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="petugas" class="form-label">Petugas <span class="text-danger">*</span></label>
                    <select class="form-select @error('petugas') is-invalid @enderror" id="petugas" name="petugas" required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach(\App\Models\Pengaliran::PETUGAS_OPTIONS as $value => $label)
                        <option value="{{ $value }}" {{ old('petugas', $pengaliran->petugas) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                        @if($pengaliran->petugas && !array_key_exists($pengaliran->petugas, \App\Models\Pengaliran::PETUGAS_OPTIONS))
                        <option value="{{ $pengaliran->petugas }}" selected>{{ $pengaliran->petugas }}</option>
                        @endif
                    </select>
                    @error('petugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-pdam">Simpan Perubahan</button>
                    <a href="{{ route('pengaliran.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
