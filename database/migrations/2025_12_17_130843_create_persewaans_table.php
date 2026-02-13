<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persewaans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penyewa');
            $table->string('no_hp');
            $table->date('tgl_sewa');
            $table->date('tgl_kembali');

            // ⭐ BARU
            $table->date('tgl_kembali_real')->nullable();
            $table->integer('denda')->default(0);

            $table->integer('lama_sewa');
            $table->integer('total_harga');
            $table->string('jaminan_sewa');

            $table->enum('status', ['disewa', 'kembali'])
                ->default('disewa');

            $table->string('metode_pembayaran');
            $table->integer('uang_bayar')->default(0);
            $table->integer('kembalian')->default(0);
            $table->string('bukti_pembayaran')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persewaans');
    }
};
