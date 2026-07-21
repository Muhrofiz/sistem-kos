<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['tagihan.penyewa.user'])
                                ->latest()->paginate(10);
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('tagihan.penyewa.user');
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:diterima,ditolak',
            'catatan'           => 'nullable|string',
        ]);

        $pembayaran->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan'           => $request->catatan,
        ]);

        // Update status tagihan
        if ($request->status_verifikasi === 'diterima') {
            $pembayaran->tagihan->update(['status_tagihan' => 'lunas']);
        } elseif ($request->status_verifikasi === 'ditolak') {
            $pembayaran->tagihan->update(['status_tagihan' => 'belum_bayar']);
        }

        return redirect()->route('admin.pembayaran.index')
                         ->with('success', 'Pembayaran berhasil diverifikasi.');
    }
}