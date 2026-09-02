<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\LoginRequest;
use App\Http\Requests\API\V1\RegisterRequest;
use App\Http\Resources\API\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::query()->create($request->safe()->only(['name', 'email', 'password', 'dni']));

        return response()->json([
            'message' => 'Registered.',
            'token' => $this->issueToken($user, $request->validated('device')),
            'token_type' => 'Bearer',
            'user' => UserResource::make($user)->resolve(),
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 401);
        }

        return response()->json([
            'message' => 'Authenticated.',
            'token' => $this->issueToken($user, $request->validated('device')),
            'token_type' => 'Bearer',
            'user' => UserResource::make($user)->resolve(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out.',
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        return response()->json([
            'authenticated' => true,
            'user' => UserResource::make($request->user())->resolve(),
        ]);
    }

    private function issueToken(User $user, ?string $device): string
    {
        $tokenName = filled($device) ? $device : 'sso-api';

        return $user->createToken($tokenName, ['*'])->plainTextToken;
    }
}
