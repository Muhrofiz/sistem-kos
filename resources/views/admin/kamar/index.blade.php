@extends('layouts.app')
@section('title', 'Manajemen Kamar')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-door-closed me-2"></i>Manajemen Kamar</h4>
        <small>Kelola data kamar kos</small>
    </div>
    <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kamar
    </a>
</div>

<div class="table-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-list-ul me-1"></i> Daftar Kamar</h6>
        <span style="font-size:.8rem;color:#94a3b8;">{{ $kamar->total() }} kamar</span>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">#</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga Sewa</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kamar as $k)
            <tr>
                <td class="ps-4">{{ $loop->iteration }}</td>
                <td>
                    <span style="font-weight:600;font-size:.9rem;">{{ $k->nomor_kamar }}</span>
                </td>
                <td>{{ $k->tipe_kamar }}</td>
                <td style="font-weight:600;color:#0d6efd;">
                    Rp {{ number_format($k->harga_sewa, 0, ',', '.') }}
                </td>
                <td style="max-width:200px;">
                    <small class="text-muted">{{ $k->fasilitas ?? '-' }}</small>
                </td>
                <td>
                    @if($k->status_kamar === 'tersedia')
                        <span class="badge" style="background:#f0fdf4;color:#16a34a;">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Tersedia
                        </span>
                    @else
                        <span class="badge" style="background:#fef2f2;color:#dc2626;">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Terisi
                        </span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="{{ route('admin.kamar.show', $k->id_kamar) }}"
                           class="btn btn-sm" style="border:1px solid #e3e8f0;color:#64748b;">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.kamar.edit', $k->id_kamar) }}"
                           class="btn btn-sm" style="border:1px solid #fbbf24;color:#d97706;background:#fffbeb;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.kamar.destroy', $k->id_kamar) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus kamar {{ $k->nomor_kamar }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm" style="border:1px solid #fca5a5;color:#dc2626;background:#fef2f2;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:.5rem;"></i>
                    <span class="text-muted">Belum ada data kamar</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($kamar->hasPages())
    <div style="padding:.75rem 1rem;border-top:1px solid #f1f5f9;">
        {{ $kamar->links() }}
    </div>
    @endif
</div>
@endsection