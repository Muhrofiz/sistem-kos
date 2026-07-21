<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    protected $table = 'penyewa';
    protected $primaryKey = 'id_penyewa';

    protected $fillable = [
        'id_user',
        'id_kamar',
        'nik',
        'alamat',
        'no_hp',
        'tanggal_masuk',
        'status_sewa',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // Relasi: Penyewa milik satu User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi: Penyewa menempati satu Kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    // Relasi: Penyewa punya banyak Tagihan
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'id_penyewa', 'id_penyewa');
    }
}