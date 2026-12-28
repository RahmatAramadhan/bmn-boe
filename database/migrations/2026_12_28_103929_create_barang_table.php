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
        Schema::create('barang', function (Blueprint $table) {
            $table->increments('id');
            $table->char('kode_barang', 10);
            $table->integer('nup');
            $table->integer('nup_lama')->nullable();
            $table->string('kode_register', 50)->unique();
            $table->string('merk', 100)->nullable();
            $table->string('tipe', 100)->nullable();
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
            $table->string('status_bmn', 30);
            $table->date('tanggal_perolehan');
            $table->decimal('nilai_perolehan', 18, 2);
            $table->string('lokasi_ruang_asli', 150);
            $table->unsignedInteger('ruang_id')->nullable();
            $table->enum('kondisi_lapangan', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->nullable();
            $table->dateTime('tidak_ditemukan_sejak')->nullable();
            $table->unsignedInteger('ruang_lapangan_id')->nullable();
            $table->unique(['kode_barang', 'nup'], 'uk_barang_kode_barang_nup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
