<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class WelcomeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'service' => 'SSO Auth API',
            'message' => 'Bienvenido al microservicio de autenticación SSO.',
            'status' => 'ok',
            'current_version' => 'v1',
            'versions' => [
                'v1' => [
                    'status' => 'stable',
                    'prefix' => '/api/v1',
                    'message' => 'Versión actual de la API de autenticación.',
                    'endpoints' => [
                        'register' => 'POST /api/v1/auth/register',
                        'login' => 'POST /api/v1/auth/login',
                        'logout' => 'POST /api/v1/auth/logout',
                        'check' => 'GET /api/v1/auth/check',
                    ],
                ],
            ],
        ]);
    }
}
