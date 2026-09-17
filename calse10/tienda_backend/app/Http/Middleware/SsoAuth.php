<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class SsoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Unauthorized. Token no proporcionado.',
            ], 401);
        }

        $ssoUrl = config('services.sso.url');

        if (! $ssoUrl) {
            return response()->json([
                'message' => 'SSO URL no configurada.',
            ], 500);
        }

        $response = Http::withToken($token)
            ->timeout(5)
            ->get("{$ssoUrl}/api/v1/auth/check");

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Unauthorized. Token inválido o expirado.',
            ], 401);
        }

        return $next($request);
    }
}
