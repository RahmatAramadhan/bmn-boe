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
        Schema::create('langkah_peminjaman', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('peminjaman_id');
            $table->string('status', 30);
            $table->unsignedInteger('pelaku_id');
            $table->dateTime('waktu');
            $table->text('catatan')->nullable();
            $table->string('foto_path', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langkah_peminjaman');
    }
};
