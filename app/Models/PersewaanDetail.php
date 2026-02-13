<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersewaanDetail extends Model
{
    protected $fillable = [
        'persewaan_id',
        'barang_id',
        'barang_unit_id',
        'nama_barang',
        'harga_sewa',
        'qty',
        'subtotal'
    ];

    public function persewaan()
    {
        return $this->belongsTo(Persewaan::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function unit()
    {
        return $this->belongsTo(BarangUnit::class, 'barang_unit_id');
    }
}
