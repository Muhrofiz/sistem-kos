<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Tagihan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_kamar'          => Kamar::count(),
            'kamar_terisi'         => Kamar::where('status_kamar', 'terisi')->count(),
            'kamar_kosong'         => Kamar::where('status_kamar', 'tersedia')->count(),
            'total_penyewa'        => Penyewa::where('status_sewa', 'aktif')->count(),
            'tagihan_belum_bayar'  => Tagihan::where('status_tagihan', 'belum_bayar')->count(),
            'pembayaran_bulan_ini' => Pembayaran::whereMonth('tanggal_bayar', now()->month)
                                        ->whereYear('tanggal_bayar', now()->year)
                                        ->where('status_verifikasi', 'diterima')
                                        ->sum('jumlah_bayar'),
        ];

        $kamar = Kamar::latest()->get();

        $penyewa = Penyewa::with(['user', 'kamar'])
                          ->where('status_sewa', 'aktif')
                          ->latest()
                          ->get();

        return view('admin.dashboard', compact('data', 'kamar', 'penyewa'));
    }
}