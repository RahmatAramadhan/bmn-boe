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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->enum('jenis_akun', ['pegawai', 'unit_kerja', 'admin']);
            $table->unsignedInteger('pegawai_id')->unique()->nullable();
            $table->unsignedInteger('unit_kerja_id')->unique()->nullable();
            $table->tinyInteger('wajib_ganti_password')->default(true);
            $table->tinyInteger('aktif')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
