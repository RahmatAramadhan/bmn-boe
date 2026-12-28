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
        Schema::create('pejabat', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('jabatan', ['kepala', 'pj_tu_rt', 'kabag_tu']);
            $table->unsignedInteger('pegawai_id');
            $table->date('mulai_berlaku');
            $table->date('selesai_berlaku')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pejabat');
    }
};
