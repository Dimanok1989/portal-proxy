<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramController extends Controller
{
    public function __invoke(Request $request, ?string $id = null, ?string $token = null, ?string $path = null)
    {
        $method = str($request->method())->lower()->toString() ?: "get";

        $response = Http::baseUrl('https://api.telegram.org')
            ->withOptions(['proxy' => 'http://ams.v.kolgaev.ru:33128'])
            ->$method("bot{$id}:{$token}/$path", $request->all());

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

        return response()->json([
            $response->json(),
            $response->status()
        ]);
    }
}
