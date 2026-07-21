<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $penyewa = Auth::user()->penyewa()->with(['kamar', 'tagihan'])->first();

        if (!$penyewa) {
            abort(404, 'Data penyewa tidak ditemukan.');
        }

        $tagihanAktif = $penyewa->tagihan()
                                ->whereIn('status_tagihan', ['belum_bayar', 'menunggu_verifikasi'])
                                ->latest()->get();

        $riwayatPembayaran = $penyewa->tagihan()
                                     ->with('pembayaran')
                                     ->where('status_tagihan', 'lunas')
                                     ->latest()->get();

        return view('penyewa.dashboard', compact('penyewa', 'tagihanAktif', 'riwayatPembayaran'));
    }
}