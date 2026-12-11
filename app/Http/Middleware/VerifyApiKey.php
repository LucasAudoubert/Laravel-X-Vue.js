<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $headerKey = $request->header('x-api-key');

        if (! is_string($headerKey) || $headerKey === '') {
            return response()->json([
                'message' => 'API key is missing.',
            ], 401);
        }

        $apiKey = ApiKey::query()
            ->with('user')
            ->where('key', hash('sha256', $headerKey))
            ->first();

        if (! $apiKey || ! $apiKey->user) {
            return response()->json([
                'message' => 'Invalid API key.',
            ], 401);
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
