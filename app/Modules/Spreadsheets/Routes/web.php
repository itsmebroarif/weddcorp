<?php

use App\Modules\Spreadsheets\Http\Controllers\SpreadsheetController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/spreadsheets', [SpreadsheetController::class, 'index'])->name('spreadsheets.index');
    Route::get('/spreadsheets/create', [SpreadsheetController::class, 'create'])->name('spreadsheets.create');
    Route::post('/spreadsheets', [SpreadsheetController::class, 'store'])->name('spreadsheets.store');
    Route::get('/spreadsheets/{spreadsheet}', [SpreadsheetController::class, 'show'])->name('spreadsheets.show');
    Route::put('/spreadsheets/{spreadsheet}/data', [SpreadsheetController::class, 'saveData'])->name('spreadsheets.data');
    Route::delete('/spreadsheets/{spreadsheet}', [SpreadsheetController::class, 'destroy'])->name('spreadsheets.destroy');
});
