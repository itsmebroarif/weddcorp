<?php

use App\Modules\Packages\Http\Controllers\ClientPackageItemController;
use App\Modules\Packages\Http\Controllers\PackageController;
use App\Modules\Packages\Http\Controllers\ServiceItemController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::resource('service-items', ServiceItemController::class)
        ->except(['show'])
        ->parameters(['service-items' => 'serviceItem']);

    Route::resource('packages', PackageController::class);

    Route::put('/packages/{package}/items', [PackageController::class, 'saveItems'])->name('packages.items.save');
    Route::post('/clients/{client}/packages', [PackageController::class, 'applyToClient'])->name('packages.apply-to-client');
    Route::put('/clients/{client}/package-items/{packageItem}', [ClientPackageItemController::class, 'update'])->name('packages.client-items.update');
    Route::delete('/clients/{client}/package-items/{packageItem}', [ClientPackageItemController::class, 'destroy'])->name('packages.client-items.destroy');
});
