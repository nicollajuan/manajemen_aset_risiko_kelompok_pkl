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
    Schema::table('assets', function (Blueprint $table) {
        // Enum pilihan status persetujuan
        $table->enum('status_approval', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu')->after('status_kondisi');
        $table->text('catatan_admin')->nullable()->after('status_approval');
    });
}

public function down(): void
{
    Schema::table('assets', function (Blueprint $table) {
        $table->dropColumn(['status_approval', 'catatan_admin']);
    });
}
};
