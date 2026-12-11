<?php

use App\Modules\Vendors\Http\Controllers\VendorCategoryController;
use App\Modules\Vendors\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::resource('vendors', VendorController::class)
        ->except(['show'])
        ->parameters(['vendors' => 'vendor']);

    Route::resource('vendor-categories', VendorCategoryController::class)
        ->except(['show'])
        ->parameters(['vendor-categories' => 'vendorCategory']);
});
