<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Persewaan extends Model
{
    protected $fillable = [
        'nama_penyewa',
        'no_hp',
        'tgl_sewa',
        'tgl_kembali',
        'tgl_kembali_real',
        'lama_sewa',
        'jaminan_sewa',
        'total_harga',
        'bukti_pembayaran',
        'status',
        'metode_pembayaran',
        'uang_bayar',
        'kembalian',

        // 🔥 WAJIB TAMBAH INI
        'denda',
        'denda_telat',
        'denda_rusak',
    ];

    protected $casts = [
        'tgl_sewa' => 'date',
        'tgl_kembali' => 'date',
        'tgl_kembali_real' => 'date',
    ];

    public function details()
    {
        return $this->hasMany(PersewaanDetail::class);
    }


    /*
|--------------------------------------------------------------------------
| FORMAT TANGGAL GLOBAL
|--------------------------------------------------------------------------
*/

    public function getTglSewaFormatAttribute()
    {
        return $this->tgl_sewa
            ? Carbon::parse($this->tgl_sewa)->translatedFormat('d F Y')
            : '-';
    }

    public function getTglKembaliFormatAttribute()
    {
        return $this->tgl_kembali
            ? Carbon::parse($this->tgl_kembali)->translatedFormat('d F Y')
            : '-';
    }

    public function getTglKembaliRealFormatAttribute()
    {
        return $this->tgl_kembali_real
            ? Carbon::parse($this->tgl_kembali_real)->translatedFormat('d F Y')
            : '-';
    }
}
