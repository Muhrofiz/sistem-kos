<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kos Kita — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            border-right: 1px solid #e3e8f0;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid #e3e8f0;
        }
        .sidebar-brand .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
        .sidebar-brand .brand-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        .sidebar-brand .brand-sub {
            font-size: .75rem;
            color: #94a3b8;
            margin: 0;
        }
        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }
        .nav-section-label {
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #94a3b8;
            padding: 0.5rem 0.75rem;
            margin-top: 0.5rem;
        }
        .sidebar-nav .nav-link {
            color: #64748b;
            padding: .6rem .9rem;
            border-radius: 10px;
            font-size: .88rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2px;
            transition: all .15s;
        }
        .sidebar-nav .nav-link i { font-size: 1.05rem; }
        .sidebar-nav .nav-link:hover {
            background: #eff6ff;
            color: #0d6efd;
        }
        .sidebar-nav .nav-link.active {
            background: #eff6ff;
            color: #0d6efd;
            font-weight: 600;
        }
        .sidebar-nav .nav-link.active i { color: #0d6efd; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid #e3e8f0;
        }
        .sidebar-footer .user-info { font-size: .82rem; color: #475569; }
        .sidebar-footer .user-name { font-weight: 600; color: #1e293b; font-size: .88rem; }

        /* Topbar */
        .topbar {
            margin-left: 260px;
            background: #ffffff;
            border-bottom: 1px solid #e3e8f0;
            padding: .85rem 2rem;
            position: sticky; top: 0; z-index: 99;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar .page-title { font-weight: 600; color: #1e293b; font-size: .95rem; }
        .topbar .breadcrumb { margin: 0; font-size: .78rem; }

        /* Main */
        .main-content { margin-left: 260px; padding: 1.75rem 2rem; }
        .page-header { margin-bottom: 1.5rem; }
        .page-header h4 { font-weight: 700; color: #1e293b; font-size: 1.2rem; margin: 0; }
        .page-header small { color: #94a3b8; }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e3e8f0;
            padding: 1.25rem;
            display: flex; align-items: center; gap: 1rem;
            transition: box-shadow .2s;
        }
        .stat-card:hover { box-shadow: 0 4px 20px rgba(13,110,253,.08); }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; flex-shrink: 0;
        }
        .stat-label { font-size: .78rem; color: #94a3b8; font-weight: 500; }
        .stat-value { font-size: 1.6rem; font-weight: 700; color: #1e293b; line-height: 1.2; }

        /* Table card */
        .table-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e3e8f0;
            overflow: hidden;
        }
        .table-card .card-header-custom {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e3e8f0;
            display: flex; align-items: center; justify-content: space-between;
            background: #fff;
        }
        .table-card .card-header-custom h6 {
            margin: 0; font-weight: 600; color: #1e293b; font-size: .92rem;
        }
        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            border-bottom: 1px solid #e3e8f0;
            padding: .75rem 1rem;
        }
        .table tbody td { padding: .85rem 1rem; vertical-align: middle; font-size: .88rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover td { background: #f8faff; }

        /* Badges */
        .badge { font-size: .73rem; padding: .35em .7em; border-radius: 6px; font-weight: 600; }

        /* Buttons */
        .btn { border-radius: 8px; font-size: .85rem; font-weight: 500; }
        .btn-primary { background: #0d6efd; border-color: #0d6efd; }
        .btn-sm { padding: .35rem .75rem; font-size: .8rem; }

        /* Form */
        .form-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e3e8f0;
            padding: 1.5rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e3e8f0;
            font-size: .88rem;
            padding: .55rem .9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,.1);
        }
        .form-label { font-weight: 600; font-size: .83rem; color: #374151; margin-bottom: .4rem; }

        /* Alert */
        .alert { border-radius: 10px; font-size: .88rem; border: none; }
        .alert-success { background: #f0fdf4; color: #166534; }
        .alert-danger { background: #fef2f2; color: #991b1b; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
        <p class="brand-name">Kos Kita</p>
        <p class="brand-sub">Sistem Manajemen Kos</p>
    </div>

    <div class="sidebar-nav">
        @if(auth()->user()->role === 'admin')
            <div class="nav-section-label">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('admin.kamar.index') }}" class="nav-link {{ request()->routeIs('admin.kamar.*') ? 'active' : '' }}">
                <i class="bi bi-door-closed"></i> Kamar
            </a>
            <a href="{{ route('admin.penyewa.index') }}" class="nav-link {{ request()->routeIs('admin.penyewa.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Penyewa
            </a>
            <div class="nav-section-label">Keuangan</div>
            <a href="{{ route('admin.tagihan.index') }}" class="nav-link {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Tagihan
            </a>
            <a href="{{ route('admin.pembayaran.index') }}" class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i> Pembayaran
            </a>
        @else
            <div class="nav-section-label">Menu Saya</div>
            <a href="{{ route('penyewa.dashboard') }}" class="nav-link {{ request()->routeIs('penyewa.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('penyewa.tagihan.index') }}" class="nav-link {{ request()->routeIs('penyewa.tagihan.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Tagihan Saya
            </a>
            <a href="{{ route('penyewa.pembayaran.riwayat') }}" class="nav-link {{ request()->routeIs('penyewa.pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat Bayar
            </a>
        @endif
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:34px;height:34px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-person-fill text-primary"></i>
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->nama }}</div>
                <div class="user-info">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm w-100" style="border:1px solid #e3e8f0;color:#64748b;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

{{-- Topbar --}}
<div class="topbar">
    <div>
        <div class="page-title">@yield('title')</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span style="font-size:.8rem;color:#94a3b8;">
            <i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>
</div>

{{-- Main Content --}}
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>