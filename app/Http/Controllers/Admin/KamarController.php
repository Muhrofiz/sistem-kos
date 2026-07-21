<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::latest()->paginate(10);
        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar|max:10',
            'tipe_kamar'  => 'required|max:50',
            'harga_sewa'  => 'required|numeric|min:0',
            'fasilitas'   => 'nullable|string',
            'status_kamar'=> 'required|in:tersedia,terisi',
        ]);

        Kamar::create($request->all());

        return redirect()->route('admin.kamar.index')
                         ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('penyewaAktif.user');
        return view('admin.kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar' => 'required|max:10|unique:kamar,nomor_kamar,' . $kamar->id_kamar . ',id_kamar',
            'tipe_kamar'  => 'required|max:50',
            'harga_sewa'  => 'required|numeric|min:0',
            'fasilitas'   => 'nullable|string',
            'status_kamar'=> 'required|in:tersedia,terisi',
        ]);

        $kamar->update($request->all());

        return redirect()->route('admin.kamar.index')
                         ->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->status_kamar === 'terisi') {
            return back()->with('error', 'Kamar sedang terisi, tidak bisa dihapus.');
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')
                         ->with('success', 'Kamar berhasil dihapus.');
    }
}