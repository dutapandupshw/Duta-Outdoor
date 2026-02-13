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
        Schema::table('persewaans', function (Blueprint $table) {
            $table->integer('denda_telat')->default(0);
            $table->integer('denda_rusak')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('persewaans', function (Blueprint $table) {
            //
        });
    }
};
