<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persewaan extends Model
{
    protected $fillable = [
        'nama_penyewa',
        'no_hp',
        'tgl_sewa',
        'tgl_kembali',
        'lama_sewa',
        'jaminan_sewa',
        'total_harga',
        'status',
        'metode_pembayaran',
        'uang_bayar',
        'kembalian',
        'bukti_pembayaran',
    ];

    public function details()
    {
        return $this->hasMany(PersewaanDetail::class);
    }
}
