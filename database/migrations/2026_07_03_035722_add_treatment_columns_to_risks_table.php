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
            $table->string('opsi_penanganan')->nullable();
$table->text('rencana_aksi')->nullable();
$table->string('keluaran')->nullable();
$table->string('target_implementasi')->nullable();
$table->string('penanggung_jawab')->nullable();
$table->string('residual_risk')->nullable();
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
