<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Yandex\VerifyCodeController;

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('yandex/verification_code', VerifyCodeController::class)->name('yandex.verification-code');
