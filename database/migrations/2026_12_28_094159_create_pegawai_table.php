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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nip', 18)->unique();
            $table->string('nama', 150);
            $table->unsignedInteger('unit_kerja_id');
            $table->string('jabatan', 100)->nullable();
            $table->string('golongan', 20)->nullable();
            $table->string('nomor_hp', 20)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->string('foto_path', 255)->nullable();
            $table->tinyInteger('status')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
