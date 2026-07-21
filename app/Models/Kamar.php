<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'nomor_kamar',
        'tipe_kamar',
        'harga_sewa',
        'fasilitas',
        'status_kamar',
    ];

    // Relasi: Kamar punya banyak Penyewa
    public function penyewa()
    {
        return $this->hasMany(Penyewa::class, 'id_kamar', 'id_kamar');
    }

    // Relasi: Kamar punya satu Penyewa aktif
    public function penyewaAktif()
    {
        return $this->hasOne(Penyewa::class, 'id_kamar', 'id_kamar')
                    ->where('status_sewa', 'aktif');
    }
}