<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiKey;


class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('x-api-key');
        $apiKey = $key ? ApiKey::where('key', $key)->first() : null;

        if (!$apiKey) {
            abort(401);
        }

        $request->setUserResolver(fn() => $apiKey->user);
        return $next($request);
    }
}
