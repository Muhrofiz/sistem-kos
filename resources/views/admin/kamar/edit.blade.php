@extends('layouts.app')
@section('title', 'Edit Kamar')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-pencil me-2"></i>Edit Kamar {{ $kamar->nomor_kamar }}</h4>
    <small>Perbarui data kamar</small>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="form-card">
            <form action="{{ route('admin.kamar.update', $kamar->id_kamar) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar"
                           class="form-control @error('nomor_kamar') is-invalid @enderror"
                           value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}">
                    @error('nomor_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <input type="text" name="tipe_kamar"
                           class="form-control @error('tipe_kamar') is-invalid @enderror"
                           value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}">
                    @error('tipe_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Sewa (Rp/bulan)</label>
                    <input type="number" name="harga_sewa"
                           class="form-control @error('harga_sewa') is-invalid @enderror"
                           value="{{ old('harga_sewa', $kamar->harga_sewa) }}">
                    @error('harga_sewa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="3">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label">Status Kamar</label>
                    <select name="status_kamar" class="form-select">
                        <option value="tersedia" {{ old('status_kamar', $kamar->status_kamar) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ old('status_kamar', $kamar->status_kamar) === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn px-4"
                            style="background:#fbbf24;color:#fff;border:none;">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                    <a href="{{ route('admin.kamar.index') }}" class="btn"
                       style="border:1px solid #e3e8f0;color:#64748b;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection