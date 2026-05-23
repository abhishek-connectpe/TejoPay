<?php

use App\Http\Controllers\Mobile\AuthController;
use App\Http\Controllers\Mobile\UserController;
use App\Http\Controllers\Mobile\ForgotPasswordController;
use App\Http\Controllers\Mobile\OtpController;
use Illuminate\Support\Facades\Route;

// Mobile Authentication Routes
Route::prefix('mobile')->group(function () {

    // User login route
    Route::post('register' , [AuthController::class , 'signup']);

});
