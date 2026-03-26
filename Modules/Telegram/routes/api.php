<?php

use Illuminate\Support\Facades\Route;
use Modules\Telegram\Http\Controllers\TelegramController;

Route::post('/telegram/webhook', [TelegramController::class, 'webhook']);
