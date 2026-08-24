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
        $table->string('status_approval')->default('Menunggu')->after('status_residual');
        $table->text('catatan_koreksi_admin')->nullable()->after('status_approval');
    });
}

public function down(): void
{
    Schema::table('risks', function (Blueprint $table) {
        $table->dropColumn(['status_approval', 'catatan_koreksi_admin']);
    });
}

};
