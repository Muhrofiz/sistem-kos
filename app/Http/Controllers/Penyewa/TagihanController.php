<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TagihanController extends Controller
{
    public function index()
    {
        $penyewa = Auth::user()->penyewa;
        $tagihan = $penyewa->tagihan()->latest()->paginate(10);
        return view('penyewa.tagihan.index', compact('tagihan'));
    }
}