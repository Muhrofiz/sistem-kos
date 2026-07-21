@extends('layouts.app')
@section('title', 'Tagihan Saya')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-receipt"></i> Tagihan Saya</h4>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Jumlah</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihan as $t)
                <tr>
                    <td class="ps-3">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $t->nama_bulan }}</td>
                    <td>{{ $t->tahun }}</td>
                    <td>Rp {{ number_format($t->jumlah_tagihan, 0, ',', '.') }}</td>
                    <td>{{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                    <td>
                        @if($t->status_tagihan === 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($t->status_tagihan === 'menunggu_verifikasi')
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        @else
                            <span class="badge bg-danger">Belum Bayar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($t->status_tagihan === 'belum_bayar')
                            <button class="btn btn-sm btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalBayar{{ $t->id_tagihan }}">
                                <i class="bi bi-upload"></i> Upload
                            </button>
                        @elseif($t->status_tagihan === 'menunggu_verifikasi')
                            <span class="text-muted small">Menunggu admin</span>
                        @else
                            <span class="text-success"><i class="bi bi-check-circle"></i></span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tagihan->hasPages())
    <div class="card-footer bg-white">
        {{ $tagihan->links() }}
    </div>
    @endif
</div>

{{-- Modal Upload --}}
@foreach($tagihan as $t)
@if($t->status_tagihan === 'belum_bayar')
<div class="modal fade" id="modalBayar{{ $t->id_tagihan }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Bukti — {{ $t->nama_bulan }} {{ $t->tahun }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('penyewa.pembayaran.upload', $t->id_tagihan) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                {{-- Info Rekening --}}
                <div style="background:#eff6ff;border-radius:10px;padding:1rem;margin-bottom:1rem;">
                    <div style="font-size:.8rem;font-weight:700;color:#0d6efd;margin-bottom:.5rem;">
                        <i class="bi bi-bank me-1"></i> Transfer ke Rekening Berikut
                    </div>
                    @foreach(config('kos.no_rekening') as $rek)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:.4rem 0;{{ !$loop->last ? 'border-bottom:1px solid #bfdbfe;' : '' }}">
                        <div>
                            <div style="font-size:.82rem;font-weight:700;color:#1e293b;">{{ $rek['bank'] }}</div>
                            <div style="font-size:.78rem;color:#64748b;">a.n. {{ $rek['atas_nama'] }}</div>
                        </div>
                        <div style="font-size:.9rem;font-weight:700;color:#0d6efd;letter-spacing:.05em;">
                            {{ $rek['no_rek'] }}
                        </div>
                    </div>
                    @endforeach
                </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Dibayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" class="form-control"
                               value="{{ $t->jumlah_tagihan }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control"
                               accept=".jpg,.jpeg,.png,.pdf" required>
                        <div class="form-text">Format: JPG, PNG, atau PDF. Maks 2MB.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection