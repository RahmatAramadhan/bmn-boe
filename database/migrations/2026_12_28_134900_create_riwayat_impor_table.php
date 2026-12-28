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
        Schema::create('riwayat_impor', function (Blueprint $table) {
            $table->increments('id');
            $table->string('jenis_berkas', 40);
            $table->string('nama_berkas', 255);
            $table->unsignedInteger('dijalankan_oleh_id');
            $table->dateTime('waktu');
            $table->enum('status', ['berhasil', 'dibatalkan']);
            $table->integer('jumlah_baru');
            $table->integer('jumlah_berubah');
            $table->integer('jumlah_hilang');
            $table->integer('jumlah_bermasalah');
            $table->integer('lokasi');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_impor');
    }
};
