<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeAssetController;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Controllers\UserController;

Route::patch('/assets/{id}/approve', [AssetController::class, 'approve'])->name('assets.approve');
Route::middleware(['auth'])->group(function () {
    // Route Approval Aset
    Route::patch('/assets/{id}/approve', [AssetController::class, 'approve'])->name('assets.approve');

    // Route Approval Risiko
    Route::patch('/risks/{id}/approve', [RiskController::class, 'approve'])->name('risks.approve');
});
Route::middleware(['auth'])->group(function () {
    Route::patch('/risks/{risk}/verify', [RiskController::class, 'verify'])
        ->name('risks.verify')
        ->middleware('can:admin-only'); // atau dicek via auth()->user()->role === 'admin'
});

Route::middleware(['auth'])->group(function () {
    Route::get('/risks/logs', [RiskController::class, 'activityLogs'])->name('risks.logs');
    Route::patch('/risks/{id}/restore', [RiskController::class, 'restore'])->name('risks.restore');
    Route::post('/risks/bulk-delete', [RiskController::class, 'bulkDelete'])->name('risks.bulk-delete');
});
Route::patch('/assets/{id}/restore', [AssetController::class, 'restore'])->name('assets.restore');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route Manajemen Pengguna (Khusus Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/assets/logs', [AssetController::class, 'activityLogs'])->name('assets.logs');
});

Route::middleware(['auth'])->group(function () {
    Route::patch('/assets/{id}/restore', [AssetController::class, 'restore'])->name('assets.restore');
});

/*
|--------------------------------------------------------------------------
| Web Routes (Halaman Depan & Auth)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Import route autentikasi bawaan Laravel Breeze (Login, Register, Logout, DLL)
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Aplikasi Terproteksi Login)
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


    // 2. Custom AJAX Route - Generate Kode Otomatis
    Route::get('/assets/generate-code/{classification}', [AssetController::class, 'generateAssetCode'])->name('assets.generate-code');
    Route::get('/risks/generate-code/{asset_id}', [RiskController::class, 'generateRiskCode'])->name('risks.generate-code');
    Route::get('/knowledge/generate-code/{type}', [KnowledgeAssetController::class, 'generateKMCode'])->name('knowledge.generate-code');


    // 3. Custom Route - Quick Update & Bulk Delete
    Route::patch('/assets/{asset}/quick-update', [AssetController::class, 'quickUpdate'])->name('assets.quick-update');
    Route::delete('/assets/bulk-delete', [AssetController::class, 'bulkDelete'])->name('assets.bulk-delete');

    Route::patch('/risks/{risk}/quick-update', [RiskController::class, 'quickUpdate'])->name('risks.quick-update');
    Route::delete('/risks/bulk-delete', [RiskController::class, 'bulkDelete'])->name('risks.bulk-delete');


    // 4. Custom Route - Approval Workflow (ACC Admin)
    Route::patch('/assets/{asset}/approve', [AssetController::class, 'approve'])->name('assets.approve');
    Route::patch('/risks/{risk}/approve', [RiskController::class, 'approve'])->name('risks.approve');
    Route::patch('/knowledge/{knowledge}/approve', [KnowledgeAssetController::class, 'approve'])->name('knowledge.approve');


    // 5. Custom Route - Restore & Force Delete (Arsip Data)
    Route::patch('/assets/{id}/restore', [AssetController::class, 'restore'])->name('assets.restore');
    Route::delete('/assets/{id}/force-delete', [AssetController::class, 'forceDelete'])->name('assets.force-delete');

    Route::patch('/risks/{id}/restore', [RiskController::class, 'restore'])->name('risks.restore');

    Route::patch('/knowledge/{id}/restore', [KnowledgeAssetController::class, 'restore'])->name('knowledge.restore');
    Route::delete('/knowledge/{id}/force-delete', [KnowledgeAssetController::class, 'forceDelete'])->name('knowledge.force-delete');


    // 6. Route Khusus Activity Logs (WAJIB DITARUH SEBELUM RESOURCE / ID KNOWLEDGE)
    Route::get('/knowledge/activity-logs', [KnowledgeAssetController::class, 'activityLogs'])->name('knowledge.logs');


    // 7. Resource Routes Utama (Aset TIK & Risiko TIK)
    Route::resource('assets', AssetController::class);
    Route::resource('risks', RiskController::class);


    // 8. Explicit Routes - Manajemen Pengetahuan (Knowledge Management)
    Route::get('/knowledge', [KnowledgeAssetController::class, 'index'])->name('knowledge.index');
    Route::get('/knowledge/create', [KnowledgeAssetController::class, 'create'])->name('knowledge.create');
    Route::post('/knowledge', [KnowledgeAssetController::class, 'store'])->name('knowledge.store');
    Route::get('/knowledge/{id}/edit', [KnowledgeAssetController::class, 'edit'])->name('knowledge.edit');
    Route::put('/knowledge/{id}', [KnowledgeAssetController::class, 'update'])->name('knowledge.update');
    Route::delete('/knowledge/{id}', [KnowledgeAssetController::class, 'destroy'])->name('knowledge.destroy');


});