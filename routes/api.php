<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;

Route::prefix('v1/chatbot')->group(function () {
    Route::post('/send', [ChatbotController::class, 'sendMessage']);
    Route::get('/history', [ChatbotController::class, 'getHistory']);
});