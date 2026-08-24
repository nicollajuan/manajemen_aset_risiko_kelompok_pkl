<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('knowledge_assets', function (Blueprint $table) {
            // 🌟 Cek apakah kolom asset_id belum ada sebelum menambahkan
            if (!Schema::hasColumn('knowledge_assets', 'asset_id')) {
                $table->foreignId('asset_id')->nullable()->after('user_id')->constrained('assets')->nullOnDelete();
            }

            // 🌟 Cek apakah kolom risk_id belum ada sebelum menambahkan
            if (!Schema::hasColumn('knowledge_assets', 'risk_id')) {
                $table->foreignId('risk_id')->nullable()->after('asset_id')->constrained('risks')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('knowledge_assets', function (Blueprint $table) {
            if (Schema::hasColumn('knowledge_assets', 'asset_id')) {
                $table->dropForeign(['asset_id']);
                $table->dropColumn('asset_id');
            }
            if (Schema::hasColumn('knowledge_assets', 'risk_id')) {
                $table->dropForeign(['risk_id']);
                $table->dropColumn('risk_id');
            }
        });
    }
};