<?php

namespace App\Http\Middleware;

use App\Models\TelegramLog;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogRequestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            TelegramLog::create([
                'bot_id' => $request->id,
                'bot_token' => $request->token,
                'type' => $request->path,
                'request_data' => $request->all(),
                'response_status' => $response->getStatusCode(),
                'response_data' => collect(json_decode($response->getContent()))->toArray(),
            ]);
        } catch (Exception) {
            //
        }

        return $response;
    }
}
