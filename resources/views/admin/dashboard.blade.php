@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h4>Selamat datang, {{ auth()->user()->nama }} 👋</h4>
    <small>Berikut ringkasan data Kos Kita hari ini</small>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;">
                <i class="bi bi-door-closed" style="color:#0d6efd;"></i>
            </div>
            <div>
                <div class="stat-label">Total Kamar</div>
                <div class="stat-value">{{ $data['total_kamar'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;">
                <i class="bi bi-door-open" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-label">Kamar Terisi</div>
                <div class="stat-value" style="color:#16a34a;">{{ $data['kamar_terisi'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fffbeb;">
                <i class="bi bi-door-closed" style="color:#d97706;"></i>
            </div>
            <div>
                <div class="stat-label">Kamar Kosong</div>
                <div class="stat-value" style="color:#d97706;">{{ $data['kamar_kosong'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eff6ff;">
                <i class="bi bi-people" style="color:#0d6efd;"></i>
            </div>
            <div>
                <div class="stat-label">Penyewa Aktif</div>
                <div class="stat-value">{{ $data['total_penyewa'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef2f2;">
                <i class="bi bi-receipt" style="color:#dc2626;"></i>
            </div>
            <div>
                <div class="stat-label">Belum Dibayar</div>
                <div class="stat-value" style="color:#dc2626;">{{ $data['tagihan_belum_bayar'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;">
                <i class="bi bi-cash-stack" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-label">Pemasukan Bulan Ini</div>
                <div class="stat-value" style="font-size:1.1rem;color:#16a34a;">
                    Rp {{ number_format($data['pembayaran_bulan_ini'], 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Kamar & Penyewa --}}
<div class="row g-3">
    {{-- Daftar Kamar --}}
    <div class="col-md-6">
        <div class="table-card">
            <div class="card-header-custom">
                <h6><i class="bi bi-door-closed me-1"></i> Daftar Kamar</h6>
                <a href="{{ route('admin.kamar.index') }}" style="font-size:.8rem;color:#0d6efd;">
                    Lihat semua
                </a>
            </div>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nomor</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamar as $k)
                    <tr>
                        <td class="ps-4" style="font-weight:600;">{{ $k->nomor_kamar }}</td>
                        <td>{{ $k->tipe_kamar }}</td>
                        <td style="font-size:.8rem;color:#0d6efd;font-weight:600;">
                            Rp {{ number_format($k->harga_sewa, 0, ',', '.') }}
                        </td>
                        <td>
                            @if($k->status_kamar === 'tersedia')
                                <span class="badge" style="background:#f0fdf4;color:#16a34a;">Tersedia</span>
                            @else
                                <span class="badge" style="background:#fef2f2;color:#dc2626;">Terisi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada kamar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Penyewa Aktif --}}
    <div class="col-md-6">
        <div class="table-card">
            <div class="card-header-custom">
                <h6><i class="bi bi-people me-1"></i> Penyewa Aktif</h6>
                <a href="{{ route('admin.penyewa.index') }}" style="font-size:.8rem;color:#0d6efd;">
                    Lihat semua
                </a>
            </div>
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>Kamar</th>
                        <th>No HP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penyewa as $p)
                    <tr>
                        <td class="ps-4">
                            <div style="font-weight:600;font-size:.85rem;">{{ $p->user->nama }}</div>
                            <small class="text-muted">{{ $p->user->email }}</small>
                        </td>
                        <td>
                            <span style="background:#eff6ff;color:#0d6efd;padding:.25rem .6rem;border-radius:6px;font-size:.8rem;font-weight:600;">
                                {{ $p->kamar->nomor_kamar }}
                            </span>
                        </td>
                        <td style="font-size:.83rem;">{{ $p->no_hp }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">Belum ada penyewa aktif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection