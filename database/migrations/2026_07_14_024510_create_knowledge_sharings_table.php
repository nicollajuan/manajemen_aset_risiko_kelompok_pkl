<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_sharings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kegiatan')->unique(); // KKM-001, KKM-002, dst.
            $table->date('tanggal_pelaksanaan');
            $table->string('nama_kegiatan'); // Sesi Sharing TIK Seri #1
            $table->text('materi_topik');
            $table->string('narasumber');
            $table->integer('jumlah_peserta')->default(0);
            $table->string('link_bukti_dukung')->nullable(); // URL Notulen/Absen
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_sharings');
    }
}; 