<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangUnit extends Model
{
    protected $fillable = [
        'barang_id',
        'kode_unit',
        'status'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
