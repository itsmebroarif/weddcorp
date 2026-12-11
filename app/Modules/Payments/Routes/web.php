<?php

use App\Modules\Payments\Http\Controllers\ExpenseController;
use App\Modules\Payments\Http\Controllers\PaymentController;
use App\Modules\Payments\Http\Controllers\PaymentTermController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::post('/payments/{payment}/void', [PaymentController::class, 'voidPayment'])->name('payments.void');

    Route::post('/clients/{client}/payment-terms', [PaymentTermController::class, 'store'])->name('payment-terms.store');
    Route::put('/payment-terms/{paymentTerm}', [PaymentTermController::class, 'update'])->name('payment-terms.update');
    Route::delete('/payment-terms/{paymentTerm}', [PaymentTermController::class, 'destroy'])->name('payment-terms.destroy');

    Route::resource('expenses', ExpenseController::class)->except(['show'])->parameters(['expenses' => 'expense']);
});
