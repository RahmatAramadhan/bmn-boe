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
        Schema::create('usulan_kebutuhan', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pengusul_id');
            $table->unsignedInteger('unit_kerja_id');
            $table->string('nama_barang', 200);
            $table->string('merk_tipe', 150)->nullable();
            $table->integer('jumlah');
            $table->decimal('harga_per_unit', 15, 2);
            $table->text('spesifikasi')->nullable();
            $table->text('alasan');
            $table->string('tautan', 500)->nullable();
            $table->dateTime('dibuat_pada');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->unsignedInteger('diputuskan_oleh_id')->nullable();
            $table->dateTime('diputuskan_pada')->nullable();
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usulan_kebutuhan');
    }
};
