<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CorrelationId
{
    public const HEADER = 'X-Correlation-ID';

    /**
     * Reuse the incoming correlation id or generate one, add it to every
     * log entry for this request, and echo it back in the response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $id = $request->header(self::HEADER);

        if (!is_string($id) || !preg_match('/^[A-Za-z0-9\-_.:]{1,128}$/', $id)) {
            $id = (string) Str::uuid();
        }

        $request->headers->set(self::HEADER, $id);
        Log::shareContext(['correlation_id' => $id]);

        $response = $next($request);
        $response->headers->set(self::HEADER, $id);

        return $response;
    }
}
