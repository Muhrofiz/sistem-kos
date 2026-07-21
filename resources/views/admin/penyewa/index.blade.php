@extends('layouts.app')
@section('title', 'Manajemen Penyewa')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-people me-2"></i>Manajemen Penyewa</h4>
        <small>Kelola data penyewa kos</small>
    </div>
    <a href="{{ route('admin.penyewa.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah Penyewa
    </a>
</div>

<div class="table-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-list-ul me-1"></i> Daftar Penyewa</h6>
        <span style="font-size:.8rem;color:#94a3b8;">{{ $penyewa->total() }} penyewa</span>
    </div>
    <table class="table mb-0">
        <thead>
            <tr>
                <th class="ps-4">#</th>
                <th>Nama Penyewa</th>
                <th>Nomor Kamar</th>
                <th>No HP</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penyewa as $p)
            <tr>
                <td class="ps-4">{{ $loop->iteration }}</td>
                <td>
                    <div style="font-weight:600;">{{ $p->user->nama }}</div>
                    <small class="text-muted">{{ $p->user->email }}</small>
                </td>
                <td>
                    <span style="background:#eff6ff;color:#0d6efd;padding:.3rem .7rem;border-radius:8px;font-size:.82rem;font-weight:600;">
                        {{ $p->kamar->nomor_kamar }}
                    </span>
                </td>
                <td>{{ $p->no_hp }}</td>
                <td>{{ $p->tanggal_masuk->format('d/m/Y') }}</td>
                <td>
                    @if($p->status_sewa === 'aktif')
                        <span class="badge" style="background:#f0fdf4;color:#16a34a;">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Aktif
                        </span>
                    @else
                        <span class="badge" style="background:#f8fafc;color:#94a3b8;">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Nonaktif
                        </span>
                    @endif
                </td>
                <td class="text-center">
                    <div class="d-flex gap-1 justify-content-center">
                        <a href="{{ route('admin.penyewa.edit', $p->id_penyewa) }}"
                           class="btn btn-sm" style="border:1px solid #fbbf24;color:#d97706;background:#fffbeb;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.penyewa.destroy', $p->id_penyewa) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus penyewa {{ $p->user->nama }}?')">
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
                    <span class="text-muted">Belum ada data penyewa</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($penyewa->hasPages())
    <div style="padding:.75rem 1rem;border-top:1px solid #f1f5f9;">
        {{ $penyewa->links() }}
    </div>
    @endif
</div>
@endsection