<?php
use App\Http\Controllers\Front\MealSelectionController;
use App\Http\Controllers\Front\InvoiceController;

Route::middleware('auth')->group(function(){
    Route::post('/meal/toggle', [MealSelectionController::class, 'toggle'])->name('meal.toggle');
    Route::post('/meal/change', [MealSelectionController::class, 'change'])->name('meal.change');
    Route::get('/invoice/{start}/{end}', [InvoiceController::class, 'generateInvoice'])->name('invoice');

});
