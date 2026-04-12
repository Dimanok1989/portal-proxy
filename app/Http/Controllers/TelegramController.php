<?php

namespace App\Http\Controllers;

use App\Models\TelegramBot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramController extends Controller
{
    /**
     * Переадресация запроса к API
     * 
     * @param \Illuminate\Http\Request $request
     * @param null|string $id
     * @param null|string $token
     * @param null|string $path
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(Request $request, ?string $id = null, ?string $token = null, ?string $path = null)
    {
        $method = str($request->method())->lower()->toString() ?: "get";
        $http = Http::baseUrl('https://api.telegram.org');

        if (!empty($files = $request->allFiles())) {

            // Начинаем построение multipart запроса
            $requestBuilder = $http;

            // Получаем все остальные поля (не файлы)
            $data = $request->except(array_keys($files));

            // Добавляем все файлы через attach
            foreach ($files as $fieldName => $file) {
                // Если это массив файлов
                if (is_array($file)) {
                    foreach ($file as $index => $singleFile) {
                        $requestBuilder = $requestBuilder->attach(
                            $fieldName . '[' . $index . ']',
                            file_get_contents($singleFile->getRealPath()),
                            $singleFile->getClientOriginalName()
                        );
                    }
                } else {
                    // Одиночный файл
                    $requestBuilder = $requestBuilder->attach(
                        $fieldName,
                        file_get_contents($file->getRealPath()),
                        $file->getClientOriginalName()
                    );
                }
            }
        } else {
            $data = $request->all();
        }

        $response = $http->$method("bot{$id}:{$token}/$path", $data);

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    /**
     * Перенаправление вебхука
     * 
     * @param \Illuminate\Http\Request $request
     * @param null|int $id Идентификатор бота
     * @param null|string $token Токен бота
     * @return \Illuminate\Http\JsonResponse
     */
    public function webhook(Request $request, ?int $id = null, ?string $token = null)
    {
        $bot = TelegramBot::query()
            ->where('bot_id', $id)
            ->where('token', $token)
            ->first();

        if (empty($bot)) {
            return response()->json([
                'message' => "Бот не настроен",
            ], 404);
        }

        if (!$bot->is_active) {
            return response()->json([
                'message' => "Бот отключен",
            ], 503);
        }

        if (!$bot->webhook_url) {
            return response()->json([
                'message' => "Боту не указана ссылка перенапрвления",
            ], 404);
        }

        $response = Http::post($bot->webhook_url, $request->all());

        return response()->json(
            $response->json(),
            $response->status()
        );
    }

    /**
     * Получает файл
     */
    public function file(Request $request, ?int $id = null, ?string $token = null, ?string $path = null)
    {
        $response = Http::withOptions(['timeout' => 300,'verify' => false])
            ->get("https://api.telegram.org/file/bot{$id}:{$token}/$path");

        if (!$response->ok()) {
            abort($response->status());
        }

        $fileName = pathinfo($path, PATHINFO_BASENAME);

        return response($response->getBody()->getContents(), 200)
            ->header('Content-Type', $response->getHeaderLine('Content-Type'))
            ->header('Content-Disposition', 'inline; filename="' . $fileName . '"');
    }
}
