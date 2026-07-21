<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function upload(Request $request, Tagihan $tagihan)
    {
        // Pastikan tagihan milik penyewa yang login
        $penyewa = Auth::user()->penyewa;
        if ($tagihan->id_penyewa !== $penyewa->id_penyewa) {
            abort(403);
        }

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'jumlah_bayar'     => 'required|numeric|min:0',
        ]);

        $path = $request->file('bukti_pembayaran')
                        ->store('bukti_pembayaran', 'public');

        Pembayaran::create([
            'id_tagihan'        => $tagihan->id_tagihan,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => $request->jumlah_bayar,
            'bukti_pembayaran'  => $path,
            'status_verifikasi' => 'pending',
        ]);

        $tagihan->update(['status_tagihan' => 'menunggu_verifikasi']);

        return redirect()->route('penyewa.dashboard')
                         ->with('success', 'Bukti pembayaran berhasil diunggah, menunggu verifikasi admin.');
    }

    public function riwayat()
    {
        $penyewa = Auth::user()->penyewa;
        $pembayaran = Pembayaran::whereHas('tagihan', function ($q) use ($penyewa) {
            $q->where('id_penyewa', $penyewa->id_penyewa);
        })->with('tagihan')->latest()->paginate(10);

        return view('penyewa.pembayaran.riwayat', compact('pembayaran'));
    }
}