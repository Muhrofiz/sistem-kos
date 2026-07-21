<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penyewa;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewa = Penyewa::with(['user', 'kamar'])->latest()->paginate(10);
        return view('admin.penyewa.index', compact('penyewa'));
    }

    public function create()
    {
        $kamar = Kamar::where('status_kamar', 'tersedia')->get();
        return view('admin.penyewa.create', compact('kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'id_kamar'      => 'required|exists:kamar,id_kamar',
            'nik'           => 'required|digits:16|unique:penyewa,nik',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|max:20',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'penyewa',
            ]);

            Penyewa::create([
                'id_user'       => $user->id,
                'id_kamar'      => $request->id_kamar,
                'nik'           => $request->nik,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'tanggal_masuk' => $request->tanggal_masuk,
                'status_sewa'   => 'aktif',
            ]);

            Kamar::where('id_kamar', $request->id_kamar)
                 ->update(['status_kamar' => 'terisi']);
        });

        return redirect()->route('admin.penyewa.index')
                         ->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function edit(Penyewa $penyewa)
    {
        $kamar = Kamar::where('status_kamar', 'tersedia')
                      ->orWhere('id_kamar', $penyewa->id_kamar)
                      ->get();
        return view('admin.penyewa.edit', compact('penyewa', 'kamar'));
    }

    public function update(Request $request, Penyewa $penyewa)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $penyewa->id_user,
            'id_kamar'      => 'required|exists:kamar,id_kamar',
            'nik'           => 'required|digits:16|unique:penyewa,nik,' . $penyewa->id_penyewa . ',id_penyewa',
            'alamat'        => 'required|string',
            'no_hp'         => 'required|max:20',
            'tanggal_masuk' => 'required|date',
            'status_sewa'   => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $penyewa) {
            $penyewa->user->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);

            // Update status kamar lama jika kamar diganti
            if ($penyewa->id_kamar != $request->id_kamar) {
                Kamar::where('id_kamar', $penyewa->id_kamar)
                     ->update(['status_kamar' => 'tersedia']);
                Kamar::where('id_kamar', $request->id_kamar)
                     ->update(['status_kamar' => 'terisi']);
            }

            $penyewa->update($request->only([
                'id_kamar', 'nik', 'alamat', 'no_hp', 'tanggal_masuk', 'status_sewa'
            ]));
        });

        return redirect()->route('admin.penyewa.index')
                         ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Penyewa $penyewa)
    {
        DB::transaction(function () use ($penyewa) {
            Kamar::where('id_kamar', $penyewa->id_kamar)
                 ->update(['status_kamar' => 'tersedia']);
            $penyewa->user->delete();
        });

        return redirect()->route('admin.penyewa.index')
                         ->with('success', 'Penyewa berhasil dihapus.');
    }
}