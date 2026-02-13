<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BarangUnit;

class Barang extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'kode_prefix', // 🔥 TAMBAHAN
        'stok',
        'stok_rusak',
        'harga_sewa',
        'gambar'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function persewaanDetails()
    {
        return $this->hasMany(PersewaanDetail::class);
    }

    public function units()
    {
        return $this->hasMany(BarangUnit::class);
    }

    // 🔥 GENERATE UNIT DENGAN PREFIX MANUAL
    public function generateUnits(int $qty)
    {
        $prefix = strtoupper($this->kode_prefix);

        // ambil nomor terakhir
        $lastNumber = BarangUnit::where('barang_id', $this->id)
            ->selectRaw("MAX(CAST(SUBSTRING(kode_unit, -3) AS UNSIGNED)) as max_no")
            ->value('max_no');

        $start = $lastNumber ? $lastNumber + 1 : 1;

        for ($i = 0; $i < $qty; $i++) {
            BarangUnit::create([
                'barang_id' => $this->id,
                'kode_unit' => $prefix . '-' . str_pad($start + $i, 3, '0', STR_PAD_LEFT),
                'status'    => 'tersedia',
            ]);
        }
    }
}
