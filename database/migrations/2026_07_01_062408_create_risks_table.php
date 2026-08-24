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
        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            
            // KOREKSI DATABASE: Mengizinkan nilai kosong (nullable) pada 3 kolom dropdown opsional
            $table->foreignId('asset_id')->nullable()->constrained('assets')->onDelete('set null');
            $table->string('kode_risiko')->unique();
            $table->string('jenis_risiko')->nullable();       
            $table->string('area_dampak')->nullable();        
            
            // Kolom Wajib
            $table->text('kontrol_teknis');       
            $table->string('ancaman');
            $table->text('kerawanan');
            $table->string('kategori_keamanan');
            $table->integer('skor_dampak');       
            $table->integer('skor_kemungkinan');  
            $table->integer('nilai_inherent_risk'); 
            $table->string('level_risiko');       
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risks');
    }
};