<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 🌟 Mensuplai angka usulan pending ke seluruh tampilan Blade (Sidebar & Header)
        View::composer('*', function ($view) {
            if (auth()->check() && auth()->user()->role === 'admin') {
                
                // 1. Notifikasi Pending Aset TIK
                $pendingAssetsCount = 0;
                if (Schema::hasTable('assets') && Schema::hasColumn('assets', 'status_approval')) {
                    $pendingAssetsCount = DB::table('assets')
                        ->whereNull('deleted_at')
                        ->where('status_approval', 'Menunggu')
                        ->count();
                }

                // 2. Notifikasi Pending Risiko SPBE
                $pendingRisksCount = 0;
                if (Schema::hasTable('risks') && Schema::hasColumn('risks', 'status_approval')) {
                    $pendingRisksCount = DB::table('risks')
                        ->whereNull('deleted_at')
                        ->where('status_approval', 'Menunggu')
                        ->count();
                }

                // 3. Notifikasi Pending Knowledge Management
                $pendingKmCount = 0;
                if (Schema::hasTable('knowledge_assets') && Schema::hasColumn('knowledge_assets', 'status_approval')) {
                    $pendingKmCount = DB::table('knowledge_assets')
                        ->whereNull('deleted_at')
                        ->where('status_approval', 'Menunggu')
                        ->count();
                }

                // Bagikan seluruh variabel ke semua template Blade
                $view->with([
                    'pendingAssetsCount' => $pendingAssetsCount,
                    'pendingRisksCount'  => $pendingRisksCount,
                    'pendingKmCount'     => $pendingKmCount,
                ]);
            }
        });
    }
}