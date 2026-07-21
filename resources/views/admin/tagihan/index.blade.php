@extends('layouts.app')
@section('title', 'Manajemen Tagihan')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-receipt me-2"></i>Manajemen Tagihan</h4>
        <small>Kelola tagihan bulanan penyewa</small>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalGenerate">
            <i class="bi bi-lightning me-1"></i> Generate Bulanan
        </button>
        <a href="{{ route('admin.tagihan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Manual
        </a>
    </div>
</div>

<div class="table-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-list-ul me-1"></i> Daftar Tagihan</h6>
        <span style="font-size:.8rem;color:#94a3b8;">{{ $tagihan->total() }} tagihan</span>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">#</th>
                <th>Nama Penyewa</th>
                <th>Periode</th>
                <th>Jumlah</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihan as $t)
            <tr>
                <td class="ps-4">{{ $loop->iteration }}</td>
                <td>
                    <div style="font-weight:600;">{{ $t->penyewa->user->nama }}</div>
                    <small class="text-muted">Kamar {{ $t->penyewa->kamar->nomor_kamar }}</small>
                </td>
                <td>{{ $t->nama_bulan }} {{ $t->tahun }}</td>
                <td style="font-weight:600;color:#0d6efd;">
                    Rp {{ number_format($t->jumlah_tagihan, 0, ',', '.') }}
                </td>
                <td>
                    @php $telat = now()->gt($t->tanggal_jatuh_tempo) && $t->status_tagihan !== 'lunas'; @endphp
                    <span style="{{ $telat ? 'color:#dc2626;font-weight:600;' : '' }}">
                        {{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @if($telat) <small>(Terlambat)</small> @endif
                    </span>
                </td>
                <td>
                    @if($t->status_tagihan === 'lunas')
                        <span class="badge" style="background:#f0fdf4;color:#16a34a;">Lunas</span>
                    @elseif($t->status_tagihan === 'menunggu_verifikasi')
                        <span class="badge" style="background:#fffbeb;color:#d97706;">Menunggu</span>
                    @else
                        <span class="badge" style="background:#fef2f2;color:#dc2626;">Belum Bayar</span>
                    @endif
                </td>
                <td class="text-center">
                    <form action="{{ route('admin.tagihan.destroy', $t->id_tagihan) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus tagihan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm" style="border:1px solid #fca5a5;color:#dc2626;background:#fef2f2;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:.5rem;"></i>
                    <span class="text-muted">Belum ada data tagihan</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($tagihan->hasPages())
    <div style="padding:.75rem 1rem;border-top:1px solid #f1f5f9;">
        {{ $tagihan->links() }}
    </div>
    @endif
</div>

{{-- Modal Generate --}}
<div class="modal fade" id="modalGenerate" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;">
                <h5 class="modal-title" style="font-size:.95rem;font-weight:700;">
                    <i class="bi bi-lightning-fill text-warning me-2"></i>Generate Tagihan Bulanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.tagihan.generate') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p style="font-size:.83rem;color:#94a3b8;">
                        Sistem akan membuat tagihan otomatis untuk semua penyewa aktif sesuai harga kamar masing-masing.
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select">
                            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                                <option value="{{ $i+1 }}" {{ now()->month == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="{{ now()->year }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Jatuh Tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                               value="{{ now()->format('Y-m-') }}10">
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-sm" style="border:1px solid #e3e8f0;color:#64748b;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-lightning me-1"></i> Generate Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection