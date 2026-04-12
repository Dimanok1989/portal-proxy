<?php

use App\Http\Controllers\TelegramController;
use App\Http\Middleware\LogRequestMiddleware;
use App\Http\Middleware\LogWebhookMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return abort(503);
    // return view('welcome');
});

Route::any('telegram/bot{id}:{token}/webhook', [TelegramController::class, 'webhook'])
    ->middleware(LogWebhookMiddleware::class);

Route::any('telegram/file/bot{id}:{token}/{path}', [TelegramController::class, 'file'])
    ->where('path', '.*');

Route::any('telegram/bot{id}:{token}/{path?}', TelegramController::class)
    ->middleware(LogRequestMiddleware::class)
    ->where('path', '.*');
