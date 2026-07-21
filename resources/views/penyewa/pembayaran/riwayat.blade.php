@extends('layouts.app')
@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-clock-history me-2"></i>Riwayat Pembayaran</h4>
    <small>Seluruh riwayat pembayaran sewa kamu</small>
</div>

<div class="table-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-list-ul me-1"></i> Daftar Pembayaran</h6>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">#</th>
                <th>Periode</th>
                <th>Tanggal Bayar</th>
                <th>Jumlah Bayar</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaran as $p)
            <tr>
                <td class="ps-4">{{ $loop->iteration }}</td>
                <td style="font-weight:600;">{{ $p->tagihan->nama_bulan }} {{ $p->tagihan->tahun }}</td>
                <td>{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                <td style="font-weight:600;color:#0d6efd;">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                <td>
                    @if($p->bukti_pembayaran)
                        <a href="{{ Storage::url($p->bukti_pembayaran) }}" target="_blank"
                           class="btn btn-sm" style="border:1px solid #bfdbfe;color:#0d6efd;background:#eff6ff;">
                            <i class="bi bi-image"></i> Lihat
                        </a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($p->status_verifikasi === 'diterima')
                        <span class="badge" style="background:#f0fdf4;color:#16a34a;">Diterima</span>
                    @elseif($p->status_verifikasi === 'ditolak')
                        <span class="badge" style="background:#fef2f2;color:#dc2626;">Ditolak</span>
                    @else
                        <span class="badge" style="background:#fffbeb;color:#d97706;">Pending</span>
                    @endif
                </td>
                <td><small class="text-muted">{{ $p->catatan ?? '-' }}</small></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:.5rem;"></i>
                    <span class="text-muted">Belum ada riwayat pembayaran</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($pembayaran->hasPages())
    <div style="padding:.75rem 1rem;border-top:1px solid #f1f5f9;">
        {{ $pembayaran->links() }}
    </div>
    @endif
</div>
@endsection