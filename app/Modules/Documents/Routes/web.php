<?php

use App\Modules\Documents\Http\Controllers\DocumentTemplateController;
use App\Modules\Documents\Http\Controllers\GeneratedDocumentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::resource('document-templates', DocumentTemplateController::class)
        ->except(['show'])
        ->parameters(['document-templates' => 'documentTemplate']);

    Route::get('/documents', [GeneratedDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [GeneratedDocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{generatedDocument}', [GeneratedDocumentController::class, 'show'])->name('documents.show');
    Route::put('/documents/{generatedDocument}', [GeneratedDocumentController::class, 'update'])->name('documents.update');
    Route::post('/documents/{generatedDocument}/finalize', [GeneratedDocumentController::class, 'finalize'])->name('documents.finalize');
    Route::get('/documents/{generatedDocument}/print', [GeneratedDocumentController::class, 'print'])->name('documents.print');
});
