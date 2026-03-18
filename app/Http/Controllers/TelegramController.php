<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramController extends Controller
{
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

    public function webhook(Request $request)
    {
        $url = env('TELEGRAM_WEBHOOK_URL');

        abort_if(empty($url), 404);

        $method = str($request->method())->lower()->toString() ?: "get";

        $response = Http::$method($url, $request->all());

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
}
