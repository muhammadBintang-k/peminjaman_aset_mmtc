<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'ADMIN') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.lending.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\LendingController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Admin\ReportController;

Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', UserController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Categories & Locations
    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);

    // Assets & Inventory
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create'); // Manual add
    Route::get('/assets/split/{inventoryId}', [AssetController::class, 'split'])->name('assets.split');
    Route::post('/assets/split/{inventoryId}', [AssetController::class, 'storeSplit'])->name('assets.storeSplit');
    Route::get('/assets/{id}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{id}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{id}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::get('/assets/{id}/download-qr', [AssetController::class, 'downloadQrCode'])->name('assets.download_qr');
    
    // Lending Validation
    Route::get('/lending', [LendingController::class, 'index'])->name('lending.index');
    Route::post('/lending/{id}/validate', [LendingController::class, 'validateData'])->name('lending.validate');
});

use App\Http\Controllers\User\LendingController as UserLendingController;

Route::middleware(['auth', 'role:USER'])->prefix('user')->name('user.')->group(function () {
    Route::get('/lending', [UserLendingController::class, 'index'])->name('lending.index');
    Route::get('/lending/group_details', [UserLendingController::class, 'getGroupDetails'])->name('lending.group_details');
    Route::get('/lending/history', [UserLendingController::class, 'history'])->name('lending.history');
    Route::get('/lending/check', [UserLendingController::class, 'checkAsset'])->name('lending.check');
    Route::post('/lending', [UserLendingController::class, 'store'])->name('lending.store');
    Route::post('/lending/{id}/return', [UserLendingController::class, 'returnBook'])->name('lending.return');
    Route::get('/lending/return_qr', [UserLendingController::class, 'returnByQr'])->name('lending.return_qr');
});
