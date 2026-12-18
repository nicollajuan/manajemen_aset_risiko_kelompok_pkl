<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('lokasi_aset')->nullable()->change();
            $table->string('status_kondisi')->nullable()->change();
            $table->string('kritikalitas')->nullable()->default('Rendah')->change();
            $table->integer('tahun')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('lokasi_aset')->nullable(false)->change();
            $table->string('status_kondisi')->nullable(false)->change();
            $table->string('kritikalitas')->nullable(false)->change();
            $table->integer('tahun')->nullable(false)->change();
        });
    }
};