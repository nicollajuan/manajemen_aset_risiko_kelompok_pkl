<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('assets', function (Blueprint $table) {
        // Kolom bawaan lama Anda
        $table->id();
        $table->string('kode_aset')->unique();
        $table->string('klasifikasi');
        $table->string('nama_aset');
        $table->string('pemilik_aset');
        $table->string('status_kondisi')->default('Aktif');
        $table->string('lokasi_aset');

        // ======================================================================
        // TAMBAHAN KOLOM BARU SESUAI TEMPLATE EXCEL (Menggunakan nullable)
        // ======================================================================
        $table->integer('tahun'); 
        $table->string('kritikalitas')->default('Rendah'); // Rendah / Sedang / Tinggi
        
        // Atribut Spesifik Perangkat Keras
        $table->text('spesifikasi_hardware')->nullable();
        
        // Atribut Spesifik Perangkat Lunak
        $table->string('url_aplikasi')->nullable();
        $table->string('ip_address')->nullable();
        $table->string('os_server')->nullable();
        $table->string('platform_aplikasi')->nullable();
        
        // Atribut Spesifik Data & Informasi
        $table->string('nomor_dokumen')->nullable();
        $table->string('format_penyimpanan')->nullable();
        $table->string('retensi_aset')->nullable();

        $table->timestamps();
    });
    Schema::table('assets', function (Blueprint $table) {
    // Menambahkan kolom sub_klasifikasi setelah klasifikasi utama
    $table->string('sub_klasifikasi')->nullable()->after('klasifikasi');
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
