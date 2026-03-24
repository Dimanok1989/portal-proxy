<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('telegram_logs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('bot_id')->nullable()->comment('Идентификатор бота');
            $table->string('bot_token')->nullable()->comment('Токен бота');
            $table->string('type')->nullable()->comment('Тип запроса');
            $table->text('request_data')->nullable()->comment('Данные запроса');
            $table->integer('response_status')->nullable()->comment('Код ответа сервера');
            $table->text('response_data')->nullable()->comment('Данные ответа сервера');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telegram_logs');
    }
};
