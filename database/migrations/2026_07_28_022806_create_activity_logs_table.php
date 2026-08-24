<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('modul')->default('Knowledge Management'); // misal: Knowledge Management
            $table->string('aksi'); // 'dibuat', 'diperbarui', 'divalidasi', 'ditolak', 'dihapus'
            $table->string('deskripsi'); // Judul atau deskripsi singkat aset
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};