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
        Schema::table('lantai', function (Blueprint $table) {
            $table->foreign('gedung_id')->references('id')->on('gedung');
        });
        
        Schema::table('ruang', function (Blueprint $table) {
            $table->foreign('lantai_id')->references('id')->on('lantai');
            $table->foreign('penanggung_jawab_id')->references('id')->on('pegawai');
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->foreign('kode_barang')->references('kode_barang')->on('jenis_barang');
            $table->foreign('ruang_id')->references('id')->on('ruang');
            $table->foreign('ruang_lapangan_id')->references('id')->on('ruang');
        });

        Schema::table('spesifikasi_barang', function (Blueprint $table) {
            $table->foreign('barang_id')->references('id')->on('barang');
            $table->foreign('diubah_oleh_id')->references('id')->on('pegawai');
        });

        Schema::table('unit_kerja', function (Blueprint $table) {
            $table->foreign('ketua_id')->references('id')->on('pegawai');
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->foreign('pegawai_id')->references('id')->on('pegawai');
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
        });

        Schema::table('pengguna_peran', function (Blueprint $table) {
            $table->foreign('pengguna_id')->references('id')->on('pengguna');
            $table->foreign('peran_id')->references('id')->on('peran');
        });

        Schema::table('pejabat', function (Blueprint $table) {
            $table->foreign('pegawai_id')->references('id')->on('pegawai');
        });

        Schema::table('izin_pinjam_unit', function (Blueprint $table) {
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
            $table->foreign('kode_barang')->references('kode_barang')->on('jenis_barang');
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->foreign('barang_id')->references('id')->on('barang');
            $table->foreign('peminjam_id')->references('id')->on('pegawai');
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
            $table->foreign('ruang_tujuan_id')->references('id')->on('ruang');
        });

        Schema::table('langkah_peminjaman', function (Blueprint $table) {
            $table->foreign('peminjaman_id')->references('id')->on('peminjaman');
            $table->foreign('pelaku_id')->references('id')->on('pegawai');
        });

        Schema::table('tanda_tangan_dbr', function (Blueprint $table) {
            $table->foreign('ruang_id')->references('id')->on('ruang');
            $table->foreign('pegawai_id')->references('id')->on('pegawai');
        });

        Schema::table('servis_barang', function (Blueprint $table) {
            $table->foreign('barang_id')->references('id')->on('barang');
            $table->foreign('dicatat_oleh_id')->references('id')->on('pegawai');
        });

        Schema::table('usulan_kebutuhan', function (Blueprint $table) {
            $table->foreign('pengusul_id')->references('id')->on('pegawai');
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerja');
            $table->foreign('diputuskan_oleh_id')->references('id')->on('pegawai');
        });

        Schema::table('riwayat_lokasi_barang', function (Blueprint $table) {
            $table->foreign('barang_id')->references('id')->on('barang');
            $table->foreign('ruang_asal_id')->references('id')->on('ruang');
            $table->foreign('ruang_tujuan_id')->references('id')->on('ruang');
            $table->foreign('peminjaman_id')->references('id')->on('peminjaman');
            $table->foreign('dicatat_oleh_id')->references('id')->on('pegawai');
        });

        Schema::table('riwayat_impor', function (Blueprint $table) {
            $table->foreign('dijalankan_oleh_id')->references('id')->on('pengguna');
        });

        Schema::table('riwayat_impor_masalah', function (Blueprint $table) {
            $table->foreign('riwayat_impor_id')->references('id')->on('riwayat_impor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('lantai', function (Blueprint $table) {
            $table->dropForeign(['gedung_id']);
        });

        Schema::table('ruang', function (Blueprint $table) {
            $table->dropForeign(['lantai_id']);
            $table->dropForeign(['penanggung_jawab_id']);
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->dropForeign(['kode_barang']);
            $table->dropForeign(['ruang_id']);
            $table->dropForeign(['ruang_lapangan_id']);
        });

        Schema::table('spesifikasi_barang', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropForeign(['diubah_oleh_id']);
        });

        Schema::table('unit_kerja', function (Blueprint $table) {
            $table->dropForeign(['ketua_id']);
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
        });

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropForeign(['pegawai_id']);
            $table->dropForeign(['unit_kerja_id']);
        });

        Schema::table('pengguna_peran', function (Blueprint $table) {
            $table->dropForeign(['pengguna_id']);
            $table->dropForeign(['peran_id']);
        });

        Schema::table('pejabat', function (Blueprint $table) {
            $table->dropForeign(['pegawai_id']);
        });

        Schema::table('izin_pinjam_unit', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropForeign(['kode_barang']);
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropForeign(['peminjam_id']);
            $table->dropForeign(['unit_kerja_id']);
            $table->dropForeign(['ruang_tujuan_id']);
        });

        Schema::table('langkah_peminjaman', function (Blueprint $table) {
            $table->dropForeign(['peminjaman_id']);
            $table->dropForeign(['pelaku_id']);
        });

        Schema::table('tanda_tangan_dbr', function (Blueprint $table) {
            $table->dropForeign(['ruang_id']);
            $table->dropForeign(['pegawai_id']);
        });

        Schema::table('servis_barang', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropForeign(['dicatat_oleh_id']);
        });

        Schema::table('usulan_kebutuhan', function (Blueprint $table) {
            $table->dropForeign(['pengusul_id']);
            $table->dropForeign(['unit_kerja_id']);
            $table->dropForeign(['diputuskan_oleh_id']);
        });

        Schema::table('riwayat_lokasi_barang', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropForeign(['ruang_asal_id']);
            $table->dropForeign(['ruang_tujuan_id']);
            $table->dropForeign(['peminjaman_id']);
            $table->dropForeign(['dicatat_oleh_id']);
        });

        Schema::table('riwayat_impor', function (Blueprint $table) {
            $table->dropForeign(['dijalankan_oleh_id']);
        });

        Schema::table('riwayat_impor_masalah', function (Blueprint $table) {
            $table->dropForeign(['riwayat_impor_id']);
        });
    }
};