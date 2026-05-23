<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\api\SMSController;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\UploadController;
use App\Http\Controllers\Api\PuzzleApiController;

Route::controller(PuzzleApiController::class)->group(function () {

    Route::get(
        'puzzles',
        'index'
    );

    Route::get(
        'puzzle/{id}',
        'show'
    );

});

// OTP routes
Route::controller(SMSController::class)->group(function () {
    Route::post('/send-otp',  'sendOtp')->name('send-otp');
    Route::post('/verify-otp',  'verifyOtp')->name('verify-otp');
});

Route::post('/auth', [AuthController::class, 'auth']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/fcm_token', [AuthController::class, 'fcm_token']);

    Route::post('/upload', [UploadController::class, 'upload']);
    Route::get('/upload/list', [UploadController::class, 'list']);
});
