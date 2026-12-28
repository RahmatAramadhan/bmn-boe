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
        Schema::create('ruang', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('lantai_id')->nullable();
            $table->string('kode_ruang', 30)->unique();
            $table->string('nama_ruang', 150);
            $table->string('jenis_ruang', 50)->nullable();
            $table->char('kode_progli', 2)->nullable();
            $table->tinyInteger('ada_dbr')->default(false);
            $table->unsignedInteger('penanggung_jawab_id')->nullable();
            $table->string('token_qr', 32)->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruang');
    }
};
