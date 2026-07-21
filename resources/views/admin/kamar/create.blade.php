@extends('layouts.app')
@section('title', 'Tambah Kamar')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Tambah Kamar</h4>
    <small>Isi form berikut untuk menambah kamar baru</small>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="form-card">
            <form action="{{ route('admin.kamar.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar"
                           class="form-control @error('nomor_kamar') is-invalid @enderror"
                           value="{{ old('nomor_kamar') }}" placeholder="Contoh: A01">
                    @error('nomor_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <input type="text" name="tipe_kamar"
                           class="form-control @error('tipe_kamar') is-invalid @enderror"
                           value="{{ old('tipe_kamar') }}" placeholder="Contoh: Standard, Deluxe, VIP">
                    @error('tipe_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Sewa (Rp/bulan)</label>
                    <input type="number" name="harga_sewa"
                           class="form-control @error('harga_sewa') is-invalid @enderror"
                           value="{{ old('harga_sewa') }}" placeholder="500000">
                    @error('harga_sewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3"
                              placeholder="Kasur, Lemari, AC, ...">{{ old('fasilitas') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status Kamar</label>
                    <select name="status_kamar" class="form-select">
                        <option value="tersedia" {{ old('status_kamar') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ old('status_kamar') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('admin.kamar.index') }}" class="btn"
                       style="border:1px solid #e3e8f0;color:#64748b;">Batal</a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-5">
        <div class="form-card" style="background:#f8fafc;">
            <h6 style="font-weight:600;color:#1e293b;margin-bottom:1rem;">
                <i class="bi bi-info-circle text-primary me-1"></i> Panduan
            </h6>
            <ul style="font-size:.85rem;color:#64748b;padding-left:1.2rem;line-height:2;">
                <li>Nomor kamar harus unik, maks 10 karakter</li>
                <li>Tipe kamar: Standard, Deluxe, VIP, dll</li>
                <li>Harga sewa dalam satuan Rupiah per bulan</li>
                <li>Fasilitas dipisah dengan koma</li>
                <li>Status otomatis berubah saat penyewa ditambahkan</li>
            </ul>
        </div>
    </div>
</div>
@endsection