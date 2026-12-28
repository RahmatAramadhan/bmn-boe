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
        Schema::create('spesifikasi_barang', function (Blueprint $table) {
            $table->unsignedInteger('barang_id');
            $table->text('teks');
            $table->unsignedInteger('diubah_oleh_id');
            $table->dateTime('diubah_pada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spesifikasi_barang');
    }
};
