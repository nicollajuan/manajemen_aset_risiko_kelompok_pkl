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
    Schema::table('risks', function (Blueprint $table) {
        $table->enum('status_verifikasi', ['Menunggu', 'Disetujui', 'Ditolak'])
              ->default('Menunggu')
              ->after('status_residual');
        $table->text('catatan_verifikasi')->nullable()->after('status_verifikasi');
        $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('catatan_verifikasi');
        $table->timestamp('verified_at')->nullable()->after('verified_by');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('risks', function (Blueprint $table) {
            //
        });
    }
};
