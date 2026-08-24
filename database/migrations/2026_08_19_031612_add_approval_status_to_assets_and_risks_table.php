<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengecekan aman untuk tabel assets
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'status_approval')) {
                $table->enum('status_approval', ['Menunggu', 'Disetujui', 'Ditolak'])
                      ->default('Menunggu');
            }
            if (!Schema::hasColumn('assets', 'alasan_penolakan')) {
                $table->text('alasan_penolakan')->nullable();
            }
        });

        // Pengecekan aman untuk tabel risks
        Schema::table('risks', function (Blueprint $table) {
            if (!Schema::hasColumn('risks', 'status_approval')) {
                $table->enum('status_approval', ['Menunggu', 'Disetujui', 'Ditolak'])
                      ->default('Menunggu');
            }
            if (!Schema::hasColumn('risks', 'alasan_penolakan')) {
                $table->text('alasan_penolakan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'alasan_penolakan')) {
                $table->dropColumn('alasan_penolakan');
            }
        });

        Schema::table('risks', function (Blueprint $table) {
            if (Schema::hasColumn('risks', 'status_approval')) {
                $table->dropColumn('status_approval');
            }
            if (Schema::hasColumn('risks', 'alasan_penolakan')) {
                $table->dropColumn('alasan_penolakan');
            }
        });
    }
};