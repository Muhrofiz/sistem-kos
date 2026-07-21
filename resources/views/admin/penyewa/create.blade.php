@extends('layouts.app')
@section('title', 'Tambah Penyewa')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-person-plus"></i> Tambah Penyewa</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 650px;">
    <div class="card-body">
        <form action="{{ route('admin.penyewa.store') }}" method="POST">
            @csrf
            <h6 class="text-muted mb-3 border-bottom pb-2">Data Akun</h6>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" placeholder="Nama lengkap penyewa">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="email@contoh.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 6 karakter">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <h6 class="text-muted mb-3 border-bottom pb-2 mt-4">Data Penyewa</h6>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kamar</label>
                <select name="id_kamar" class="form-select @error('id_kamar') is-invalid @enderror">
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($kamar as $k)
                        <option value="{{ $k->id_kamar }}" {{ old('id_kamar') == $k->id_kamar ? 'selected' : '' }}>
                            {{ $k->nomor_kamar }} — {{ $k->tipe_kamar }} (Rp {{ number_format($k->harga_sewa, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('id_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">NIK</label>
                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                       value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="16">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">No HP</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat Asal</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                          rows="2" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                       value="{{ old('tanggal_masuk') }}">
                @error('tanggal_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('admin.penyewa.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection