<?php

use App\Http\Controllers\Api\SmsController;
use Illuminate\Support\Facades\Route;

Route::middleware('project.api_key')->group(function () {
    Route::post('/sms/send', [SmsController::class, 'send']);
    Route::get('/sms/history', [SmsController::class, 'history']);
});
