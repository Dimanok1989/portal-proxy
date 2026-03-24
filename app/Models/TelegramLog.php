<?php

namespace App\Models;

use App\Casts\JsonText;
use Illuminate\Database\Eloquent\Model;

class TelegramLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bot_id',
        'bot_token',
        'bot_exists',
        'is_active',
        'type',
        'request_data',
        'response_data',
        'response_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'request_data' => JsonText::class,
        'response_data' => JsonText::class,
    ];
}
