<?php

it('returns the welcome payload with the current api version', function () {
    $this->getJson('/')
        ->assertOk()
        ->assertJsonPath('service', 'SSO Auth API')
        ->assertJsonPath('message', 'Bienvenido al microservicio de autenticación SSO.')
        ->assertJsonPath('status', 'ok')
        ->assertJsonPath('current_version', 'v1')
        ->assertJsonPath('versions.v1.status', 'stable')
        ->assertJsonPath('versions.v1.prefix', '/api/v1')
        ->assertJsonPath('versions.v1.message', 'Versión actual de la API de autenticación.')
        ->assertJsonPath('versions.v1.endpoints.register', 'POST /api/v1/auth/register')
        ->assertJsonPath('versions.v1.endpoints.login', 'POST /api/v1/auth/login')
        ->assertJsonPath('versions.v1.endpoints.logout', 'POST /api/v1/auth/logout')
        ->assertJsonPath('versions.v1.endpoints.check', 'GET /api/v1/auth/check');
});
