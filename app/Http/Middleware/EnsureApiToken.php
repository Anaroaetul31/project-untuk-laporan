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
        // Mendukung fallback ke config services jika diperlukan
        $expected = (string) config('services.' . strtolower(str_replace('_API_TOKEN', '', $tokenKey)) . '.token', env($tokenKey));
        
        if ($expected === '' || $request->bearerToken() !== $expected) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 401);
        }

        return $next($request);
    }
}
