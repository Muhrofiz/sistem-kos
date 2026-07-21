<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan',
        'tanggal_bayar',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status_verifikasi',
        'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    // Relasi: Pembayaran milik satu Tagihan
    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }
}