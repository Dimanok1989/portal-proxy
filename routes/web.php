<?php

use App\Http\Controllers\TelegramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return abort(503);
    // return view('welcome');
});

Route::any('telegram/bot{id}:{token}/webhook', [TelegramController::class, 'webhook']);
Route::any('telegram/bot{id}:{token}/{path?}', TelegramController::class)
    ->where('path', '.*');