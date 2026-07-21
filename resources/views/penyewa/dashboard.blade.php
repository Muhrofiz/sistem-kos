@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h4>Halo, {{ auth()->user()->nama }} 👋</h4>
    <small>Selamat datang di portal penyewa Kos Kita</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="form-card h-100">
            <h6 style="font-weight:700;color:#1e293b;margin-bottom:1.25rem;">
                <i class="bi bi-door-closed text-primary me-2"></i>Informasi Kamar
            </h6>
            <div style="display:flex;flex-direction:column;gap:.8rem;">
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Nomor Kamar</span>
                    <span style="font-size:.85rem;font-weight:700;color:#0d6efd;">{{ $penyewa->kamar->nomor_kamar }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Tipe</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $penyewa->kamar->tipe_kamar }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Harga Sewa</span>
                    <span style="font-size:.85rem;font-weight:700;color:#16a34a;">
                        Rp {{ number_format($penyewa->kamar->harga_sewa, 0, ',', '.') }}/bulan
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Fasilitas</span>
                    <span style="font-size:.85rem;text-align:right;max-width:200px;">{{ $penyewa->kamar->fasilitas ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:.83rem;color:#94a3b8;">Tanggal Masuk</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $penyewa->tanggal_masuk->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-card h-100">
            <h6 style="font-weight:700;color:#1e293b;margin-bottom:1.25rem;">
                <i class="bi bi-person-circle text-primary me-2"></i>Profil Saya
            </h6>
            <div style="text-align:center;margin-bottom:1rem;">
                <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#0d6efd,#6ea8fe);display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
                    <i class="bi bi-person-fill" style="font-size:1.5rem;color:#fff;"></i>
                </div>
                <div style="font-weight:700;font-size:.95rem;color:#1e293b;">{{ auth()->user()->nama }}</div>
                <div style="font-size:.8rem;color:#94a3b8;">{{ auth()->user()->email }}</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:.8rem;">
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">NIK</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $penyewa->nik }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.7rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">No HP</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $penyewa->no_hp }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:.83rem;color:#94a3b8;">Status</span>
                    <span class="badge" style="background:#f0fdf4;color:#16a34a;">
                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tagihan Aktif --}}
<div class="table-card mb-4">
    <div class="card-header-custom">
        <h6><i class="bi bi-receipt me-1"></i> Tagihan Aktif</h6>
        <a href="{{ route('penyewa.tagihan.index') }}" style="font-size:.8rem;color:#0d6efd;">Lihat semua</a>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">Periode</th>
                <th>Jumlah</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihanAktif as $t)
            <tr>
                <td class="ps-4 fw-semibold">{{ $t->nama_bulan }} {{ $t->tahun }}</td>
                <td style="font-weight:600;color:#0d6efd;">Rp {{ number_format($t->jumlah_tagihan, 0, ',', '.') }}</td>
                <td>
                    @php $telat = now()->gt($t->tanggal_jatuh_tempo); @endphp
                    <span style="{{ $telat ? 'color:#dc2626;font-weight:600;' : '' }}">
                        {{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @if($telat)<small> (Terlambat)</small>@endif
                    </span>
                </td>
                <td>
                    @if($t->status_tagihan === 'menunggu_verifikasi')
                        <span class="badge" style="background:#fffbeb;color:#d97706;">Menunggu Verifikasi</span>
                    @else
                        <span class="badge" style="background:#fef2f2;color:#dc2626;">Belum Bayar</span>
                    @endif
                </td>
                <td class="text-center">
                    @if($t->status_tagihan === 'belum_bayar')
                        <button class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#modalBayar{{ $t->id_tagihan }}">
                            <i class="bi bi-upload me-1"></i> Upload Bukti
                        </button>
                    @else
                        <span style="font-size:.8rem;color:#94a3b8;">Menunggu admin</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">
                    <i class="bi bi-check-circle-fill" style="font-size:1.8rem;color:#16a34a;display:block;margin-bottom:.4rem;"></i>
                    <span style="font-size:.85rem;color:#94a3b8;">Semua tagihan sudah lunas</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Riwayat Pembayaran --}}
<div class="table-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-clock-history me-1"></i> Riwayat Pembayaran</h6>
        <a href="{{ route('penyewa.pembayaran.riwayat') }}" style="font-size:.8rem;color:#0d6efd;">Lihat semua</a>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">Periode</th>
                <th>Jumlah Bayar</th>
                <th>Tanggal Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatPembayaran as $t)
                @foreach($t->pembayaran as $p)
                <tr>
                    <td class="ps-4 fw-semibold">{{ $t->nama_bulan }} {{ $t->tahun }}</td>
                    <td style="font-weight:600;color:#16a34a;">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                    <td><span class="badge" style="background:#f0fdf4;color:#16a34a;">Lunas</span></td>
                </tr>
                @endforeach
            @empty
            <tr>
                <td colspan="4" class="text-center py-4">
                    <span style="font-size:.85rem;color:#94a3b8;">Belum ada riwayat pembayaran</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal Upload --}}
@foreach($tagihanAktif as $t)
@if($t->status_tagihan === 'belum_bayar')
<div class="modal fade" id="modalBayar{{ $t->id_tagihan }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;">
                <h5 class="modal-title" style="font-size:.95rem;font-weight:700;">
                    <i class="bi bi-upload text-primary me-2"></i>Upload Bukti — {{ $t->nama_bulan }} {{ $t->tahun }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('penyewa.pembayaran.upload', $t->id_tagihan) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jumlah Dibayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" class="form-control"
                               value="{{ $t->jumlah_tagihan }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf" required>
                        <div style="font-size:.78rem;color:#94a3b8;margin-top:.3rem;">
                            Format: JPG, PNG, atau PDF. Maks 2MB.
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-sm" style="border:1px solid #e3e8f0;color:#64748b;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-upload me-1"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection