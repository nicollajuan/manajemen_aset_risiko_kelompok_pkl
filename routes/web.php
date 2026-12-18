<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeAssetController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\PreventBackHistory;

Route::delete('/assets/bulk-force-destroy', [AssetController::class, 'bulkForceDestroy'])->name('assets.bulk-force-destroy');

Route::delete('/assets/{id}/force-destroy', [AssetController::class, 'forceDestroy'])->name('assets.force-destroy');

Route::middleware(['auth'])->group(function () {
    Route::get('/knowledge/export-pdf', [KnowledgeAssetController::class, 'exportPdf'])->name('knowledge.export-pdf');
    Route::get('/knowledge/export-excel', [KnowledgeAssetController::class, 'exportExcel'])->name('knowledge.export-excel');
});

Route::middleware(['auth'])->group(function () {
    // Route khusus Export Manajemen Risiko TIK
    Route::get('/risks/export-excel', [RiskController::class, 'exportExcel'])->name('risks.export-excel');
    Route::get('/risks/export-pdf', [RiskController::class, 'exportPdf'])->name('risks.export-pdf');

    // Route Resource Risiko yang sudah ada
    Route::resource('risks', RiskController::class);
});

Route::post('/assets/import', [AssetController::class, 'import'])->name('assets.import');
Route::get('/assets/generate-code/{klasifikasi}', [AssetController::class, 'generateAssetCode'])
    ->name('assets.generate-code');
/*
|--------------------------------------------------------------------------
| Web Routes (Halaman Depan & Auth)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Import route autentikasi bawaan Laravel Breeze (Login, Register, Logout, dll)
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Aplikasi Terproteksi Login & Prevent Back History)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', PreventBackHistory::class])->group(function () {

    // 1. Dashboard & Profile
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/logout-confirm', function () {
        return view('auth.logout-confirm');
    })->name('logout.confirm');


    // 2. Export & Preview Laporan (Wajib Ditaruh SEBELUM Route Resource)
    Route::get('/assets/export-excel', [AssetController::class, 'exportExcel'])->name('assets.export-excel');
    Route::get('/assets/export-pdf', [AssetController::class, 'exportPdf'])->name('assets.export-pdf');
    Route::get('/assets/preview-pdf', [AssetController::class, 'previewPdf'])->name('assets.preview-pdf');


    // 3. Custom AJAX Route - Generate Kode Otomatis
    Route::get('/assets/generate-code/{classification}', [AssetController::class, 'generateAssetCode'])->name('assets.generate-code');
    Route::get('/risks/generate-code/{asset_id}', [RiskController::class, 'generateRiskCode'])->name('risks.generate-code');
    Route::get('/knowledge/generate-code/{type}', [KnowledgeAssetController::class, 'generateKMCode'])->name('knowledge.generate-code');


    // 4. Custom Route - Quick Update, Activity Logs & Bulk Delete
    Route::get('/assets/logs', [AssetController::class, 'activityLogs'])->name('assets.logs');
    Route::patch('/assets/{asset}/quick-update', [AssetController::class, 'quickUpdate'])->name('assets.quick-update');
    Route::delete('/assets/bulk-delete', [AssetController::class, 'bulkDelete'])->name('assets.bulk-delete');

    Route::get('/risks/logs', [RiskController::class, 'activityLogs'])->name('risks.logs');
    Route::patch('/risks/{risk}/quick-update', [RiskController::class, 'quickUpdate'])->name('risks.quick-update');
    Route::post('/risks/bulk-delete', [RiskController::class, 'bulkDelete'])->name('risks.bulk-delete');

    Route::get('/knowledge/activity-logs', [KnowledgeAssetController::class, 'activityLogs'])->name('knowledge.logs');


    // 5. Custom Route - Approval Workflow (ACC Admin / Checker)
    Route::patch('/assets/{id}/approve', [AssetController::class, 'approve'])->name('assets.approve');
    Route::patch('/risks/{id}/approve', [RiskController::class, 'approve'])->name('risks.approve');
    Route::patch('/risks/{risk}/verify', [RiskController::class, 'verify'])->name('risks.verify');
    Route::patch('/knowledge/{knowledge}/approve', [KnowledgeAssetController::class, 'approve'])->name('knowledge.approve');


    // 6. Custom Route - Restore & Force Delete (Pemusnahan & Pemulihan Arsip Data)
    Route::patch('/assets/{id}/restore', [AssetController::class, 'restore'])->name('assets.restore');
    Route::delete('/assets/{id}/force-destroy', [AssetController::class, 'forceDestroy'])->name('assets.force-destroy');

    Route::patch('/risks/{id}/restore', [RiskController::class, 'restore'])->name('risks.restore');
    Route::delete('/risks/{id}/force-destroy', [RiskController::class, 'forceDestroy'])->name('risks.force-destroy');

    Route::patch('/knowledge/{id}/restore', [KnowledgeAssetController::class, 'restore'])->name('knowledge.restore');
    Route::delete('/knowledge/{id}/force-destroy', [KnowledgeAssetController::class, 'forceDelete'])->name('knowledge.force-destroy');
    Route::get('/knowledge/download/{id}', [KnowledgeAssetController::class, 'downloadFile'])->name('knowledge.download');


    // 7. Route Manajemen Pengguna (User Management)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');


    // 8. Resource Routes Utama (Aset TIK & Risiko TIK)
    Route::resource('assets', AssetController::class);
    Route::resource('risks', RiskController::class);


    // 9. Explicit Routes - Manajemen Pengetahuan (Knowledge Management)
    Route::get('/knowledge', [KnowledgeAssetController::class, 'index'])->name('knowledge.index');
    Route::get('/knowledge/create', [KnowledgeAssetController::class, 'create'])->name('knowledge.create');
    Route::post('/knowledge', [KnowledgeAssetController::class, 'store'])->name('knowledge.store');
    Route::get('/knowledge/{id}/edit', [KnowledgeAssetController::class, 'edit'])->name('knowledge.edit');
    Route::put('/knowledge/{id}', [KnowledgeAssetController::class, 'update'])->name('knowledge.update');
    Route::delete('/knowledge/{id}', [KnowledgeAssetController::class, 'destroy'])->name('knowledge.destroy');

});