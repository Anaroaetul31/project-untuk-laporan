<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $tokenKey
     */
    public function handle(Request $request, Closure $next, string $tokenKey = 'PERMINTAAN_API_TOKEN'): Response
    {
        $serviceKey = strtolower(str_replace('_API_TOKEN', '', $tokenKey));
        $expected = (string) config("services.{$serviceKey}.token", env($tokenKey));
        
        $bearer = $request->bearerToken();
        $header = $request->header('X-API-TOKEN');
        $query = $request->query('api_token');
        $provided = $bearer ?: ($header ?: $query);

        if (empty($expected) || $provided !== $expected) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 401);
        }

        return $next($request);
    }
}
