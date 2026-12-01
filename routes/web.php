<?php

use App\Http\Controllers\DriverApplicationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::post('/motoristas', [DriverApplicationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('drivers.store');
