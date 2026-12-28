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
        Schema::create('tanda_tangan_dbr', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ruang_id');
            $table->enum('peran_penanda_tangan', ['penanggung_jawab_ruang', 'kepala']);
            $table->unsignedInteger('pegawai_id');
            $table->char('sidik_isi', 64);
            $table->string('kode_verifikasi', 40)->unique();
            $table->dateTime('ditandatangani_pada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanda_tangan_dbr');
    }
};
