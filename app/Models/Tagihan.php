<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_penyewa',
        'bulan',
        'tahun',
        'jumlah_tagihan',
        'tanggal_jatuh_tempo',
        'status_tagihan',
    ];

    protected $casts = [
        'tanggal_jatuh_tempo' => 'date',
    ];

    // Nama bulan dalam Bahasa Indonesia
    public function getNamaBulanAttribute(): string
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $bulan[$this->bulan] ?? '-';
    }

    // Relasi: Tagihan milik satu Penyewa
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'id_penyewa', 'id_penyewa');
    }

    // Relasi: Tagihan punya banyak Pembayaran
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan', 'id_tagihan');
    }

    // Relasi: Tagihan punya satu Pembayaran terakhir
    public function pembayaranTerakhir()
    {
        return $this->hasOne(Pembayaran::class, 'id_tagihan', 'id_tagihan')
                    ->latest();
    }
}