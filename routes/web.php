<?php

use App\Http\Controllers\RiceItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('rice.index');
});

Route::middleware('auth')->group(function () {
    Route::resource('rice', RiceItemController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('payments', PaymentController::class);
});

require __DIR__.'/auth.php';