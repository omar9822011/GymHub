<?php

use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->controller(PasswordResetController::class)->group(function () {
    Route::get('/forgot-password', 'request')->name('password.request');
    Route::post('/forgot-password', 'email')->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', 'reset')->name('password.reset');
    Route::post('/reset-password', 'update')->middleware('throttle:5,1')->name('password.update');
});
