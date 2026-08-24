<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_expertises', function (Blueprint $table) {
            $table->id();
            $table->string('nip_id_pegawai')->nullable();
            $table->string('nama_pegawai');
            $table->string('jabatan_unit_kerja');
            $table->text('keahlian_spesifik'); // Network Security, Laravel, DB Tuning
            $table->string('sertifikasi_lisensi')->nullable(); // CCNA, CEH, Laravel Certified
            $table->enum('peran_km', ['Mentor / SME', 'Kontributor Utama', 'Kontributor'])->default('Kontributor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_expertises');
    }
};