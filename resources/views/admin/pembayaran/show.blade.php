@extends('layouts.app')
@section('title', 'Detail Pembayaran')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-cash-coin me-2"></i>Detail Pembayaran</h4>
        <small>Periksa bukti dan verifikasi pembayaran</small>
    </div>
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-sm"
       style="border:1px solid #e3e8f0;color:#64748b;">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="form-card h-100">
            <h6 style="font-weight:700;color:#1e293b;margin-bottom:1.25rem;">
                <i class="bi bi-info-circle text-primary me-2"></i>Informasi Pembayaran
            </h6>
            <div style="display:flex;flex-direction:column;gap:.85rem;">
                <div style="display:flex;justify-content:space-between;padding-bottom:.75rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Nama Penyewa</span>
                    <span style="font-size:.85rem;font-weight:600;color:#1e293b;">{{ $pembayaran->tagihan->penyewa->user->nama }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.75rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Periode</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $pembayaran->tagihan->nama_bulan }} {{ $pembayaran->tagihan->tahun }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.75rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Jumlah Tagihan</span>
                    <span style="font-size:.85rem;font-weight:600;">Rp {{ number_format($pembayaran->tagihan->jumlah_tagihan, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.75rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Tanggal Bayar</span>
                    <span style="font-size:.85rem;font-weight:600;">{{ $pembayaran->tanggal_bayar->format('d/m/Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:.75rem;border-bottom:1px solid #f1f5f9;">
                    <span style="font-size:.83rem;color:#94a3b8;">Jumlah Dibayar</span>
                    <span style="font-size:.85rem;font-weight:700;color:#16a34a;">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:.83rem;color:#94a3b8;">Status</span>
                    <span>
                        @if($pembayaran->status_verifikasi === 'diterima')
                            <span class="badge" style="background:#f0fdf4;color:#16a34a;">Diterima</span>
                        @elseif($pembayaran->status_verifikasi === 'ditolak')
                            <span class="badge" style="background:#fef2f2;color:#dc2626;">Ditolak</span>
                        @else
                            <span class="badge" style="background:#fffbeb;color:#d97706;">Pending</span>
                        @endif
                    </span>
                </div>
                @if($pembayaran->catatan)
                <div style="background:#f8fafc;border-radius:10px;padding:.75rem;margin-top:.5rem;">
                    <div style="font-size:.75rem;color:#94a3b8;margin-bottom:.3rem;">Catatan Admin</div>
                    <div style="font-size:.85rem;color:#374151;">{{ $pembayaran->catatan }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        {{-- Bukti Pembayaran --}}
        <div class="form-card mb-3">
            <h6 style="font-weight:700;color:#1e293b;margin-bottom:1rem;">
                <i class="bi bi-image text-primary me-2"></i>Bukti Pembayaran
            </h6>
            @if($pembayaran->bukti_pembayaran)
                @php $ext = pathinfo($pembayaran->bukti_pembayaran, PATHINFO_EXTENSION); @endphp
                @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                    <div style="text-align:center;background:#f8fafc;border-radius:10px;padding:1rem;">
                        <img src="{{ Storage::url($pembayaran->bukti_pembayaran) }}"
                             style="max-width:100%;max-height:280px;border-radius:8px;object-fit:contain;">
                    </div>
                @else
                    <div style="text-align:center;padding:2rem;background:#f8fafc;border-radius:10px;">
                        <i class="bi bi-file-earmark-pdf" style="font-size:3rem;color:#dc2626;"></i>
                        <div style="margin-top:.5rem;">
                            <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}" target="_blank"
                               class="btn btn-sm" style="border:1px solid #bfdbfe;color:#0d6efd;background:#eff6ff;">
                                <i class="bi bi-eye me-1"></i> Buka File PDF
                            </a>
                        </div>
                    </div>
                @endif
            @else
                <div style="text-align:center;padding:2rem;background:#f8fafc;border-radius:10px;">
                    <i class="bi bi-image" style="font-size:2.5rem;color:#cbd5e1;"></i>
                    <p class="text-muted mt-2 mb-0" style="font-size:.85rem;">Tidak ada bukti pembayaran</p>
                </div>
            @endif
        </div>

        {{-- Form Verifikasi --}}
        @if($pembayaran->status_verifikasi === 'pending')
        <div class="form-card">
            <h6 style="font-weight:700;color:#1e293b;margin-bottom:1rem;">
                <i class="bi bi-check2-square text-primary me-2"></i>Verifikasi Pembayaran
            </h6>
            <form action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id_pembayaran) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2"
                              placeholder="Catatan untuk penyewa..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="status_verifikasi" value="diterima"
                            class="btn flex-fill"
                            style="background:#16a34a;color:#fff;border:none;">
                        <i class="bi bi-check-circle me-1"></i> Terima Pembayaran
                    </button>
                    <button type="submit" name="status_verifikasi" value="ditolak"
                            class="btn flex-fill"
                            style="background:#fef2f2;color:#dc2626;border:1px solid #fca5a5;"
                            onclick="return confirm('Yakin tolak pembayaran ini?')">
                        <i class="bi bi-x-circle me-1"></i> Tolak
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection