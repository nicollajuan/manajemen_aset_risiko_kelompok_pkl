<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset_km')->unique(); // AP-001, AP-002, dst.
            $table->string('nama_aset_pengetahuan');
            $table->enum('jenis_pengetahuan', ['Tacit', 'Explicit']);
            $table->string('kategori_pengetahuan'); // Keamanan Informasi, Pengembang Aplikasi, Infrastruktur
            $table->text('deskripsi_ringkas')->nullable();
            $table->string('unit_pemilik'); // Subbagian TIK, Seksi Aplikasi, dll.
            $table->string('media_format')->nullable(); // PDF, Video Mentoring, Wiki
            $table->string('lokasi_link_repositori')->nullable(); // Link Google Drive / Github
            $table->string('tingkat_aksesibilitas')->default('Internal'); // Internal, Terbatas, Publik
            $table->date('tanggal_pembaruan')->nullable();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->onDelete('set null');
            $table->foreignId('risk_id')->nullable()->constrained('risks')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_assets');
    }
};