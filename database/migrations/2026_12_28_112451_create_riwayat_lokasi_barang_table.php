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
        Schema::create('riwayat_lokasi_barang', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('barang_id');
            $table->unsignedInteger('ruang_asal_id')->nullable();
            $table->unsignedInteger('ruang_tujuan_id');
            $table->enum('sebab', ['peminjaman_pribadi', 'peminjaman_unit', 'edit_tim_bmn']);
            $table->unsignedInteger('peminjaman_id')->nullable();
            $table->unsignedInteger('dicatat_oleh_id');
            $table->dateTime('waktu');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_lokasi_barang');
    }
};
