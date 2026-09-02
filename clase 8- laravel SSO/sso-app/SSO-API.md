# SSO Auth API

Microservicio REST de autenticación para prácticas locales y entornos DEV. No hay vistas, Vite ni frontend: solo JSON y tokens Bearer con Laravel Sanctum.

Este archivo es la documentación completa del servicio.

## Stack

| Pieza | Versión / detalle |
| --- | --- |
| PHP | 8.3+ (probado con 8.5) |
| Laravel | 13 |
| Sanctum | 4 |
| Tests | Pest 5 |
| Auth | Personal Access Tokens (`Authorization: Bearer {token}`) |

## Estructura actual

```text
sso-app/
├── README.md                           ← arranque para estudiantes (clone, .env, puertos)
├── SSO-API.md                          ← esta guía
├── app/
│   ├── Http/
│   │   ├── Controllers/Controller.php
│   │   ├── Controllers/API/V1/WelcomeController.php
│   │   ├── Controllers/API/V1/AuthController.php
│   │   ├── Requests/API/V1/LoginRequest.php
│   │   ├── Requests/API/V1/RegisterRequest.php
│   │   └── Resources/API/V1/UserResource.php
│   ├── Models/User.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/app.php                   ← API + GET / welcome + /up
├── config/sanctum.php
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   └── 2026_09_01_232017_create_personal_access_tokens_table.php
│   └── seeders/DatabaseSeeder.php
├── routes/api.php                      ← única archivo de rutas de negocio
└── tests/Feature/Http/Controllers/API/V1/
    ├── AuthControllerTest.php
    └── WelcomeControllerTest.php
```

| Archivo | Rol |
| --- | --- |
| `WelcomeController` | JSON de bienvenida en `GET /` con versiones |
| `AuthController` | `register`, `login`, `logout`, `check` |
| `LoginRequest` / `RegisterRequest` | Validación de entrada |
| `UserResource` | JSON del usuario sin `password` ni `remember_token` |
| `User` | Trait `HasApiTokens` de Sanctum |
| `AppServiceProvider` | Rate limits `api` (60/min) y `login` (5/min) |
| `routes/api.php` | Prefijo `/api/v1` |
| `bootstrap/app.php` | Carga API, `GET /` y `/up`. Excepciones siempre en JSON |

## Qué se eliminó (y por qué)

Este microservicio no renderiza HTML ni corre frontend.

| Eliminado | Motivo |
| --- | --- |
| `routes/web.php` | No hay UI. `GET /` es JSON y se registra en `bootstrap/app.php` |
| `routes/console.php` y el comando `inspire` | No hay comandos Artisan de negocio |
| `resources/views`, `resources/css`, `resources/js` | Sin Blade ni assets |
| `vite.config.js`, `package.json`, `package-lock.json`, `.npmrc` | Sin pipeline de frontend |
| `public/build` | Restos compilados de Vite |
| `tests/Feature/ExampleTest.php` | Probaba la ruta web `/` |
| `tests/Unit/ExampleTest.php` | Placeholder (`true === true`) |
| `database/migrations/..._create_jobs_table.php` | Este servicio no encola jobs |

Se mantiene `/up` (health check de Laravel). No es una ruta de negocio.

## Paso a paso de la implementación

1. **API only.** `php artisan install:api` instaló Sanctum, publicó `routes/api.php` y la migración `personal_access_tokens`.
2. **Modelo `User`.** Trait `Laravel\Sanctum\HasApiTokens` para emitir y revocar tokens.
3. **Controladores versionados.** Todo el HTTP de auth quedó en `App\Http\Controllers\API\V1\AuthController`.
4. **Validación.** Form Requests en `app/Http/Requests/API/V1`. El controlador solo usa `validated()` / `safe()`.
5. **Respuesta de usuario.** `UserResource` expone `id`, `name`, `email`, `dni`. Se desactivó el wrap `data` de los resources.
6. **Tokens.** Login y registro llaman a `createToken($device, ['*'])`. El cliente envía `Authorization: Bearer {token}`.
7. **Rutas protegidas.** `logout` y `check` usan `auth:sanctum`. Token ausente, inválido o revocado → `401`.
8. **Seguridad.**
   - Login: 5 intentos/minuto por `email + IP`.
   - API: 60 requests/minuto por usuario autenticado o IP.
   - Tokens expiran a los 7 días (`SANCTUM_EXPIRATION=10080`).
9. **Limpieza.** Se quitaron web, consola, vistas, Vite y tests de ejemplo.

## Endpoints

Prefijo de negocio: `/api/v1`. Laravel agrega `/api` al archivo `routes/api.php`.

| Método | URL | Auth | Descripción |
| --- | --- | --- | --- |
| `GET` | `/` | No | Welcome JSON: mensaje, versión actual y endpoints |
| `POST` | `/api/v1/auth/register` | No | Crea usuario y emite token |
| `POST` | `/api/v1/auth/login` | No | Valida credenciales y emite token |
| `POST` | `/api/v1/auth/logout` | Bearer | Revoca el token actual |
| `GET` | `/api/v1/auth/check` | Bearer | Confirma si el token sigue vigente |
| `GET` | `/up` | No | Health check del framework |

Nombres de ruta: `welcome`, `api.v1.auth.register`, `api.v1.auth.login`, `api.v1.auth.logout`, `api.v1.auth.check`.

### `GET /`

Punto de entrada del microservicio. No requiere token.

```http
GET /
Accept: application/json
```

`200`

```json
{
  "service": "SSO Auth API",
  "message": "Bienvenido al microservicio de autenticación SSO.",
  "status": "ok",
  "current_version": "v1",
  "versions": {
    "v1": {
      "status": "stable",
      "prefix": "/api/v1",
      "message": "Versión actual de la API de autenticación.",
      "endpoints": {
        "register": "POST /api/v1/auth/register",
        "login": "POST /api/v1/auth/login",
        "logout": "POST /api/v1/auth/logout",
        "check": "GET /api/v1/auth/check"
      }
    }
  }
}
```

Cuando exista `v2`, se agrega otra clave en `versions` y `current_version` apunta a la vigente.

### Códigos de estado

| Código | Cuándo |
| --- | --- |
| `200` | Welcome, login, logout o check OK |
| `201` | Registro OK |
| `401` | Credenciales incorrectas, o token ausente / inválido / revocado |
| `422` | Validación fallida |
| `429` | Rate limit (login 5/min o API 60/min) |

---

### `POST /api/v1/auth/register`

Crea el usuario, hashea la contraseña (cast `hashed` del modelo) y devuelve un token.

**Body**

| Campo | Reglas |
| --- | --- |
| `name` | required, string, max 255 |
| `email` | required, email, max 255, unique en `users` |
| `password` | required, `Password::defaults()` (mín. 8), confirmed |
| `password_confirmation` | debe coincidir con `password` |
| `dni` | opcional, integer de 8 dígitos, unique en `users` |
| `device` | opcional, string, max 255. Nombre del token (repo que consume el SSO) |

```http
POST /api/v1/auth/register
Content-Type: application/json
Accept: application/json

{
  "name": "Ada Lovelace",
  "email": "ada@example.com",
  "password": "password",
  "password_confirmation": "password",
  "dni": 30123456,
  "device": "catalogo-local"
}
```

`201`

```json
{
  "message": "Registered.",
  "token": "1|xxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Ada Lovelace",
    "email": "ada@example.com",
    "dni": 30123456
  }
}
```

Errores típicos `422`: email tomado, `dni` tomado, `dni` inválido, password sin confirmación, campos vacíos.

---

### `POST /api/v1/auth/login`

Si email o password no coinciden responde `401` (no revela si el usuario existe).

**Body**

| Campo | Reglas |
| --- | --- |
| `email` | required, email |
| `password` | required, string |
| `device` | opcional, string, max 255 |

```http
POST /api/v1/auth/login
Content-Type: application/json
Accept: application/json

{
  "email": "dev@example.com",
  "password": "password",
  "device": "catalogo-local"
}
```

`200`

```json
{
  "message": "Authenticated.",
  "token": "1|xxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Dev User",
    "email": "dev@example.com",
    "dni": 30123456
  }
}
```

`401`

```json
{
  "message": "The provided credentials are incorrect."
}
```

`device` nombra el token (`catalogo-local`, `blog-dev`, …). Si no se envía, el nombre es `sso-api`.

---

### `POST /api/v1/auth/logout`

Borra de `personal_access_tokens` solo el token de este request. Otros tokens del mismo usuario siguen válidos.

```http
POST /api/v1/auth/logout
Authorization: Bearer 1|xxxxxxxx
Accept: application/json
```

`200`

```json
{
  "message": "Logged out."
}
```

---

### `GET /api/v1/auth/check`

Úsalo desde otros repos para saber si el token todavía es válido.

```http
GET /api/v1/auth/check
Authorization: Bearer 1|xxxxxxxx
Accept: application/json
```

`200`

```json
{
  "authenticated": true,
  "user": {
    "id": 1,
    "name": "Dev User",
    "email": "dev@example.com",
    "dni": 30123456
  }
}
```

Si el token no existe, expiró o fue revocado: `401`.

---

## Cómo usarlo desde otro repo local

1. `POST /api/v1/auth/login` → guardar `token`.
2. En cada request protegida: `Authorization: Bearer {token}`.
3. Para validar sesión: `GET /api/v1/auth/check`.
4. Para cerrar sesión: `POST /api/v1/auth/logout`.

Ejemplo desde otra app Laravel:

```php
$response = Http::acceptJson()->post('http://localhost:8000/api/v1/auth/login', [
    'email' => $email,
    'password' => $password,
    'device' => config('app.name'),
]);

$token = $response->json('token');

$check = Http::acceptJson()
    ->withToken($token)
    ->get('http://localhost:8000/api/v1/auth/check');

if (! $check->successful()) {
    // redirigir a login
}
```

cURL:

```bash
curl -X POST http://localhost:8000/api/v1/auth/login ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"dev@example.com\",\"password\":\"password\",\"device\":\"catalogo-local\"}"

curl http://localhost:8000/api/v1/auth/check ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer PEGA_EL_TOKEN"
```

## Arranque local

La guía paso a paso para estudiantes (requisitos, `.env`, SQLite/MySQL, conflictos de puerto y comprobación) está en **[README.md](README.md)**. Receta mínima:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve --port=8001
```

- El seeder crea 10 usuarios de factory. Password de factory: `password`.
- `.env.example` usa SQLite. Si tu `.env` usa MySQL, esa base tiene que existir antes de migrar y el nombre no debe coincidir con el de otra app del curso.
- Si el puerto `8000` ya está ocupado, usá `--port=8001` (o el que esté libre) y alineá `APP_URL` en el `.env`.

Variables propias de este servicio:

| Variable | Default | Qué hace |
| --- | --- | --- |
| `SANCTUM_EXPIRATION` | `10080` (7 días) | Minutos hasta que un token vence |
| `APP_URL` | `http://localhost:8000` | URL base del SSO |

## Tablas que usa el SSO

| Tabla | Uso |
| --- | --- |
| `users` | Cuentas (`name`, `email`, `password`, `dni`) |
| `personal_access_tokens` | Tokens Sanctum (hash SHA-256, abilities, `expires_at`) |

El token plano (`1|xxxxx`) se muestra **una sola vez** en login/register. En la base solo queda el hash.

## Tests

```bash
php artisan test --compact tests/Feature/Http/Controllers/API/V1/AuthControllerTest.php
```

Cubren:

- registro exitoso y persistencia de usuario + token (con y sin `dni`)
- `422` por campos faltantes, email repetido, `dni` repetido, `dni` inválido y password sin confirmar
- login exitoso
- `422` por email inválido o campos vacíos
- `401` por email desconocido o password incorrecto (sin crear token)
- logout que borra el token actual
- `401` en logout/check sin token
- check con token válido
- `401` con token inválido o ya revocado

## Qué no incluye (y cuándo lo vas a necesitar)

- **OAuth2 / OpenID Connect (Passport):** si las otras apps deben redirigir al SSO, mostrar consentimiento y volver con un `code`. Sanctum cubre tokens Bearer entre microservicios, no ese flujo.
- **Refresh tokens:** el actual dura 7 días. Se puede agregar un endpoint de refresh más adelante.
- **Roles y permisos:** el token se emite con ability `*`. Los scopes (`orders:read`, etc.) se pasan en `createToken()`.
- **Reset de password / verificación de email:** no hay endpoints ni mails.
- **CORS de producción:** en local Laravel permite `*` en `/api/*`. Si un frontend en otro puerto falla desde el navegador, hay que publicar y ajustar CORS.
- **HTTPS:** en DEV alcanza HTTP local. No commitees `.env` ni tokens.
