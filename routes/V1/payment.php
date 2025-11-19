<?php

use App\Http\Controllers\PaymentController;
use App\Utils\Constant;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Form Routes
|--------------------------------------------------------------------------
|| Routes for payment
|--------------------------------------------------------------------------
|

*/

// Protected routes - require authent

Route::get('/', [PaymentController::class, 'index'])
    ->name('payment.index');
