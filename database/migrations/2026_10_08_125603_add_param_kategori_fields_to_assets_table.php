<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'param_kategori_fisik')) {
                $table->string('param_kategori_fisik')->nullable()->after('status_kondisi');
            }
            if (!Schema::hasColumn('assets', 'param_kategori_sarana')) {
                $table->string('param_kategori_sarana')->nullable()->after('param_kategori_fisik');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['param_kategori_fisik', 'param_kategori_sarana']);
        });
    }
};