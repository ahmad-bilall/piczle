<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\PuzzleController;







// dash
Route::middleware([AuthMiddleware::class])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
//system setting
Route::get('/system-setting', [SystemSettingController::class, 'index'])->name('system.setting');
Route::post('/system-setting/update', [SystemSettingController::class, 'update'])->name('system.setting.update');



Route::resource('puzzle', PuzzleController::class);

Route::get(
    'puzzle-status/{id}',
    [PuzzleController::class, 'status']
)->name('puzzle.status');
});

Route::controller(AuthController::class)->group(function () {

    // Login
    Route::get('/', 'login')->name('login');
    Route::post('/match-login', 'match_login')->name('match-login');
    // Signup
    Route::get('/signup', 'signup')->name('signup');
    Route::post('/insert-signup', 'insert_signup')->name('insert-signup');
    // Logout
    Route::post('/logout', 'logout')->name('logout');
    // Forgot password
    Route::get('/forget', 'forget')->name('forget');
    Route::post('/forget-message', 'forget_message')->name('forget_message');
    // OTP
    Route::get('/otp', 'otp')->name('otp');
    Route::post('/matching-route', 'matching_route')->name('matching_route');
    // Reset password
    Route::get('/reset', 'reset')->name('reset');
    Route::post('/reset-password', 'update_password')->name('reset_password');
});

