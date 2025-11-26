<?php


use App\Http\Controllers\Front\HotelMealController;


Route::middleware('auth')->group(function () {

    Route::get('/hotel/{hotel}/meals', [HotelMealController::class,'index'])->name('meals.index');
    Route::get('/hotel/{hotel}/meals/create', [HotelMealController::class,'create'])->name('meals.create');
    Route::post('/hotel/{hotel}/meals', [HotelMealController::class,'store'])->name('meals.store');

    Route::get('/hotel/{hotel}/meals/{meal}/edit', [HotelMealController::class,'edit'])->name('meals.edit');
    Route::put('/hotel/{hotel}/meals/{meal}', [HotelMealController::class,'update'])->name('meals.update');

    Route::delete('/hotel/{hotel}/meals/{meal}', [HotelMealController::class,'destroy'])->name('meals.destroy');
    Route::get('/customer/{hotel}', [HotelMealController::class,'customersIndex'])->name('customer.index');
    Route::get('/customer/meals/add', [HotelMealController::class,'customerCreate'])->name('customer.meals.add');
    Route::post('customer/meals', [HotelMealController::class,'customerStore'])->name('customer.meals.store');
    Route::get('/customer/{customer}/delete', [HotelMealController::class,'customerDestroy'])->name('customer.destroy');
});


