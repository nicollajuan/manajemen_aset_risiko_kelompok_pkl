<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 🌟 Ganti 'knowledge' ke 'knowledges' (atau nama tabel KM kamu di phpMyAdmin)
        if (Schema::hasTable('knowledges')) {
            Schema::table('knowledges', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('assets')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('risks')) {
            Schema::table('risks', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('knowledges')) {
            Schema::table('knowledges', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('assets')) {
            Schema::table('assets', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('risks')) {
            Schema::table('risks', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};