<?php

use App\Modules\Dashboard\Http\Controllers\DashboardController;
use App\Modules\Dashboard\Http\Controllers\GuideController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('dashboard/presentasi', [DashboardController::class, 'presentation'])->name('dashboard.presentation');
    Route::get('dashboard/laporan', [DashboardController::class, 'report'])->name('dashboard.report');
    Route::get('panduan', [GuideController::class, 'index'])->name('guide.index');
});
