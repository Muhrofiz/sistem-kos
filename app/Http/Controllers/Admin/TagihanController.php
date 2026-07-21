<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with(['penyewa.user', 'penyewa.kamar'])
                          ->latest()->paginate(10);
        return view('admin.tagihan.index', compact('tagihan'));
    }

    public function create()
    {
        $penyewa = Penyewa::with(['user', 'kamar'])
                          ->where('status_sewa', 'aktif')->get();
        return view('admin.tagihan.create', compact('penyewa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penyewa'          => 'required|exists:penyewa,id_penyewa',
            'bulan'               => 'required|integer|between:1,12',
            'tahun'               => 'required|integer|min:2000',
            'jumlah_tagihan'      => 'required|numeric|min:0',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);

        // Cek duplikasi tagihan
        $exists = Tagihan::where('id_penyewa', $request->id_penyewa)
                         ->where('bulan', $request->bulan)
                         ->where('tahun', $request->tahun)
                         ->exists();

        if ($exists) {
            return back()->with('error', 'Tagihan bulan ini sudah ada untuk penyewa tersebut.')
                         ->withInput();
        }

        Tagihan::create($request->all());

        return redirect()->route('admin.tagihan.index')
                         ->with('success', 'Tagihan berhasil dibuat.');
    }

    public function generateBulanan(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2000',
            'tanggal_jatuh_tempo' => 'required|date',
        ]);

        $penyewaAktif = Penyewa::with('kamar')
                                ->where('status_sewa', 'aktif')->get();
        $berhasil = 0;
        $skip = 0;

        foreach ($penyewaAktif as $penyewa) {
            $exists = Tagihan::where('id_penyewa', $penyewa->id_penyewa)
                             ->where('bulan', $request->bulan)
                             ->where('tahun', $request->tahun)
                             ->exists();
            if (!$exists) {
                Tagihan::create([
                    'id_penyewa'          => $penyewa->id_penyewa,
                    'bulan'               => $request->bulan,
                    'tahun'               => $request->tahun,
                    'jumlah_tagihan'      => $penyewa->kamar->harga_sewa,
                    'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                    'status_tagihan'      => 'belum_bayar',
                ]);
                $berhasil++;
            } else {
                $skip++;
            }
        }

        return redirect()->route('admin.tagihan.index')
                         ->with('success', "$berhasil tagihan berhasil digenerate, $skip dilewati (sudah ada).");
    }

    public function destroy(Tagihan $tagihan)
    {
        $tagihan->delete();
        return redirect()->route('admin.tagihan.index')
                         ->with('success', 'Tagihan berhasil dihapus.');
    }
}