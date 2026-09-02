<?php

use App\Models\User;

describe('register', function () {
    it('registers a user and returns a bearer token', function () {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'dni' => 30123456,
            'device' => 'catalogo-local',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('message', 'Registered.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.name', 'Ada Lovelace')
            ->assertJsonPath('user.email', 'ada@example.com')
            ->assertJsonPath('user.dni', 30123456)
            ->assertJsonMissingPath('user.password');

        expect($response->json('token'))->toBeString()->not->toBeEmpty();

        $this->assertDatabaseHas('users', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'dni' => 30123456,
        ]);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $response->json('user.id'),
            'name' => 'catalogo-local',
        ]);
    });

    it('returns 422 when required register fields are missing', function () {
        $this->postJson('/api/v1/auth/register', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name' => 'The name field is required.',
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
    });

    it('returns 422 when the email has already been taken', function () {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'taken@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email' => 'The email has already been taken.',
            ]);
    });

    it('returns 422 when the password confirmation does not match', function () {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'password_confirmation' => 'different-password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'password' => 'The password field confirmation does not match.',
            ]);
    });

    it('registers a user without dni', function () {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertCreated()
            ->assertJsonPath('user.dni', null);

        $this->assertDatabaseHas('users', [
            'email' => 'ada@example.com',
            'dni' => null,
        ]);
    });

    it('returns 422 when the dni has already been taken', function () {
        User::factory()->create(['dni' => 30123456]);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'dni' => 30123456,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'dni' => 'The dni has already been taken.',
            ]);
    });

    it('returns 422 when the dni is not 8 digits', function (int $dni) {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'dni' => $dni,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'dni' => 'The dni field must be 8 digits.',
            ]);
    })->with([
        'too short' => [1234567],
        'too long' => [123456789],
    ]);
});

describe('login', function () {
    it('authenticates a user and returns a bearer token', function () {
        $user = User::factory()->create([
            'email' => 'dev@example.com',
            'dni' => 30123456,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'dev@example.com',
            'password' => 'password',
            'device' => 'catalogo-local',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Authenticated.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'dev@example.com')
            ->assertJsonPath('user.dni', 30123456)
            ->assertJsonMissingPath('user.password');

        expect($response->json('token'))->toBeString()->not->toBeEmpty();

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'catalogo-local',
        ]);
    });

    it('returns 422 when required login fields are missing', function () {
        $this->postJson('/api/v1/auth/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email' => 'The email field is required.',
                'password' => 'The password field is required.',
            ]);
    });

    it('returns 422 when the email is not valid', function () {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'not-an-email',
            'password' => 'password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email' => 'The email field must be a valid email address.',
            ]);
    });

    it('returns 401 when the credentials are incorrect', function (array $credentials) {
        User::factory()->create(['email' => 'dev@example.com']);

        $this->postJson('/api/v1/auth/login', $credentials)
            ->assertUnauthorized()
            ->assertJsonPath('message', 'The provided credentials are incorrect.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    })->with([
        'unknown email' => [['email' => 'missing@example.com', 'password' => 'password']],
        'wrong password' => [['email' => 'dev@example.com', 'password' => 'wrong-password']],
    ]);
});

describe('logout', function () {
    it('revokes the current access token', function () {
        $user = User::factory()->create();
        $token = $user->createToken('sso-api')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    });

    it('returns 401 when no token is provided', function () {
        $this->postJson('/api/v1/auth/logout')
            ->assertUnauthorized();
    });
});

describe('check', function () {
    it('returns the authenticated user when the token is valid', function () {
        $user = User::factory()->create([
            'name' => 'Dev User',
            'email' => 'dev@example.com',
            'dni' => 30123456,
        ]);
        $token = $user->createToken('sso-api')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/auth/check')
            ->assertOk()
            ->assertJsonPath('authenticated', true)
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.name', 'Dev User')
            ->assertJsonPath('user.email', 'dev@example.com')
            ->assertJsonPath('user.dni', 30123456)
            ->assertJsonMissingPath('user.password');
    });

    it('returns 401 when no token is provided', function () {
        $this->getJson('/api/v1/auth/check')
            ->assertUnauthorized();
    });

    it('returns 401 when the token is invalid', function () {
        $this->withToken('invalid-token')
            ->getJson('/api/v1/auth/check')
            ->assertUnauthorized();
    });

    it('returns 401 when the token was revoked', function () {
        $user = User::factory()->create();
        $token = $user->createToken('sso-api')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/v1/auth/check')
            ->assertUnauthorized();
    });
});
