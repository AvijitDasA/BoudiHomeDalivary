<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Admin\MealController as AdminMealController;
use App\Http\Controllers\Front\DashboardController;
require __DIR__.'/auth.php';
require __DIR__.'/hotel.php';
require __DIR__.'/customer.php';

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});







Route::middleware(['auth','is_admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::resource('hotels', AdminHotelController::class);
    Route::resource('hotels.meals', AdminMealController::class);
    Route::get('invoices', [\App\Http\Controllers\Admin\InvoiceController::class,'index'])->name('invoices.index');
});

