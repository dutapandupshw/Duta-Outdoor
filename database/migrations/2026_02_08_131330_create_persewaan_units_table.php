<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('persewaan_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persewaan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('barang_unit_id')->constrained('barang_units');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persewaan_units');
    }
};
