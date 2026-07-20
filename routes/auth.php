<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('register', [RegisterController::class, 'stepOne'])->name('register.step-one');
Route::post('register', [RegisterController::class, 'storeStepOne'])->name('register.step-one.store');
Route::get('register/country', [RegisterController::class, 'stepTwo'])->name('register.step-two');
Route::post('register/country', [RegisterController::class, 'storeStepTwo'])->name('register.step-two.store');
Route::get('register/payment', [RegisterController::class, 'stepThree'])->name('register.step-three');
Route::post('register/payment', [RegisterController::class, 'complete'])->name('register.complete');

Route::get('{guard}/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
    ->where('guard', 'admin|teacher')
    ->name('password.request');
Route::post('{guard}/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->where('guard', 'admin|teacher')
    ->name('password.email');
Route::get('{guard}/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
    ->where('guard', 'admin|teacher')
    ->name('password.reset');
Route::post('{guard}/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->where('guard', 'admin|teacher')
    ->name('password.update');
