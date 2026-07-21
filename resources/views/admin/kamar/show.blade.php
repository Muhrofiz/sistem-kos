@extends('layouts.app')
@section('title', 'Detail Kamar')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-eye"></i> Detail Kamar {{ $kamar->nomor_kamar }}</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td class="fw-semibold text-muted" width="180">Nomor Kamar</td>
                <td>{{ $kamar->nomor_kamar }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted">Tipe Kamar</td>
                <td>{{ $kamar->tipe_kamar }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted">Harga Sewa</td>
                <td>Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted">Fasilitas</td>
                <td>{{ $kamar->fasilitas ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-semibold text-muted">Status</td>
                <td>
                    @if($kamar->status_kamar === 'tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @else
                        <span class="badge bg-danger">Terisi</span>
                    @endif
                </td>
            </tr>
            @if($kamar->penyewaAktif)
            <tr>
                <td class="fw-semibold text-muted">Penyewa Saat Ini</td>
                <td>{{ $kamar->penyewaAktif->user->nama }}</td>
            </tr>
            @endif
        </table>
        <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection