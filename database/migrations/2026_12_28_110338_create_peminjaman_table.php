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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('barang_id');
            $table->enum('jenis', ['pribadi', 'unit_kerja']);
            $table->unsignedInteger('peminjam_id');
            $table->unsignedInteger('unit_kerja_id')->nullable();
            $table->unsignedInteger('ruang_tujuan_id')->nullable();
            $table->text('keperluan');
            $table->enum('status', ['diajukan', 'disetujui_ketua', 'disetujui_pj_tu_rt', 'disetujui_kabag_tu', 'siap_diambil', 'dipinjam', 'ditolak', 'dikembalikan', 'dibatalkan']);
            $table->enum('kondisi_saat_kembali', ['baik', 'rusak_ringan', 'rusak_berat'])->nullable();
            $table->integer('barang_aktif_id')->unique()->nullable();
            $table->dateTime('dibuat_pada');
            $table->dateTime('selesai_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
