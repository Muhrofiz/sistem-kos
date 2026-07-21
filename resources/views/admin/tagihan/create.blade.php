@extends('layouts.app')
@section('title', 'Tambah Tagihan Manual')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-plus-circle"></i> Tambah Tagihan Manual</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('admin.tagihan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Penyewa</label>
                <select name="id_penyewa" class="form-select @error('id_penyewa') is-invalid @enderror">
                    <option value="">-- Pilih Penyewa --</option>
                    @foreach($penyewa as $p)
                        <option value="{{ $p->id_penyewa }}" {{ old('id_penyewa') == $p->id_penyewa ? 'selected' : '' }}>
                            {{ $p->user->nama }} — Kamar {{ $p->kamar->nomor_kamar }}
                        </option>
                    @endforeach
                </select>
                @error('id_penyewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Bulan</label>
                    <select name="bulan" class="form-select @error('bulan') is-invalid @enderror">
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                            <option value="{{ $i + 1 }}" {{ old('bulan', now()->month) == $i + 1 ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                    @error('bulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tahun</label>
                    <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                           value="{{ old('tahun', now()->year) }}">
                    @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Tagihan (Rp)</label>
                <input type="number" name="jumlah_tagihan" class="form-control @error('jumlah_tagihan') is-invalid @enderror"
                       value="{{ old('jumlah_tagihan') }}" placeholder="500000">
                @error('jumlah_tagihan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>
                <input type="date" name="tanggal_jatuh_tempo" class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror"
                       value="{{ old('tanggal_jatuh_tempo') }}">
                @error('tanggal_jatuh_tempo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.tagihan.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection