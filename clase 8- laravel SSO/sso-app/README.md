# SSO Auth API

Guía de inicio para estudiantes de **EducacionIT** — asignatura **Arquitectura de Software Avanzada en PHP**.

Este repositorio es un **microservicio REST de autenticación (SSO)** hecho con Laravel. No tiene pantallas ni frontend: responde JSON y emite tokens Bearer con Laravel Sanctum. Otras apps del curso (catálogo, blog, tienda, etc.) pueden usarlo para registrarse, iniciar sesión, cerrar sesión y validar si un token sigue vigente.

Este archivo sirve para **instalar, configurar y arrancar** el proyecto en tu máquina, sin pisar otros servicios que ya tengas corriendo. La documentación de endpoints, códigos HTTP y ejemplos de consumo está en **[SSO-API.md](SSO-API.md)**.

---

## Qué vas a levantar

| Pieza | Valor |
| --- | --- |
| PHP | 8.3 o superior (probado con 8.5) |
| Laravel | 13 |
| Auth | Laravel Sanctum (Personal Access Tokens) |
| Base de datos recomendada para clase | SQLite (no necesita MySQL ni Docker) |
| Puerto por defecto | `8000` |
| URL de bienvenida | `http://127.0.0.1:8000/` |
| Prefijo de la API | `http://127.0.0.1:8000/api/v1` |

No hace falta Node, npm ni Vite. Este servicio es solo PHP.

Seguí los pasos **en orden, del 1 al 14**. Si ya tenés el proyecto clonado, arrancá en el paso 3.

---

## Paso 1. Verificar que tenés las herramientas

Abrí una terminal (PowerShell en Windows, Terminal en macOS/Linux) y ejecutá:

```bash
php -v
composer -V
git --version
```

Tenés que ver:

1. **PHP 8.3 o más nuevo.** Si el comando falla o muestra una versión menor, instalá PHP desde [https://php.new](https://php.new) o usá el stack que te indiquen en clase (XAMPP, Laragon, Herd, etc.).
2. **Composer.** Gestor de dependencias de PHP. Si no está: [https://getcomposer.org/download/](https://getcomposer.org/download/).
3. **Git.** Para clonar el repositorio.
4. **Extensiones PHP habituales de Laravel:** `pdo_sqlite` (si usás SQLite), `pdo_mysql` (si usás MySQL), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`.
5. **Cliente HTTP (opcional pero útil):** [Postman](https://www.postman.com/), [Insomnia](https://insomnia.rest/) o la extensión REST Client de VS Code / Cursor. También alcanza `curl`.

MySQL **no es obligatorio**. El `.env.example` de este repo usa SQLite para que puedas trabajar sin instalar un motor extra.

---

## Paso 2. Clonar el repositorio

1. Elegí una carpeta de trabajo (escritorio o la carpeta de la materia).
2. Cloná el repo del curso (reemplazá la URL si el docente te pasó otra):

```bash
git clone https://github.com/yarielsulroca/EducaIT2026.git
```

3. Entrá al clon:

```bash
cd EducaIT2026
```

Si ya tenés el código (pendrive, ZIP, aula virtual o un `git pull` previo), saltá el `git clone` y pasá al paso 3.

---

## Paso 3. Entrar a la carpeta de esta app

La raíz de **este** microservicio es la carpeta que contiene los archivos `artisan` y `composer.json`. En el repo del curso suele estar en:

```bash
cd "clase 8- laravel SSO/sso-app"
```

Las comillas importan: el nombre de carpeta tiene espacios.

Comprobación rápida: si existe el archivo `artisan`, estás en el lugar correcto.

```bash
ls artisan
```

En PowerShell también sirve `dir artisan`.

---

## Paso 4. Instalar las dependencias de PHP

En la raíz del proyecto (`sso-app`):

```bash
composer install
```

Qué pasa acá:

1. Composer lee `composer.json` y descarga Laravel, Sanctum, Pest, etc. en la carpeta `vendor/`.
2. La primera vez puede tardar unos minutos.
3. Si aparece un error de versión de PHP, volvé al paso 1 y actualizá PHP a 8.3+.
4. Si aparece un error de memoria, cerrá otros programas o ejecutá:

**Windows (PowerShell):**

```powershell
$env:COMPOSER_MEMORY_LIMIT=-1; composer install
```

**macOS / Linux:**

```bash
COMPOSER_MEMORY_LIMIT=-1 composer install
```

No subas la carpeta `vendor/` a Git: cada estudiante la genera en su máquina.

---

## Paso 5. Crear el archivo `.env`

Laravel **no** usa el `.env` del compañero ni el del docente. Cada clon necesita el suyo. El archivo `.env` **no se sube a Git**; la plantilla que sí va al repo es `.env.example`.

**Windows (PowerShell o CMD):**

```powershell
copy .env.example .env
```

**macOS / Linux:**

```bash
cp .env.example .env
```

Si el archivo `.env` ya existe, no lo pises: pasá al paso 6.

---

## Paso 6. Configurar el `.env`

Abrí `.env` en el editor. Es un archivo de texto con líneas `CLAVE=valor`. No uses comillas salvo que el valor tenga espacios.

Para arrancar en clase (SQLite, sin pelearte con MySQL) dejá **como mínimo** esto:

```dotenv
APP_NAME="SSO Auth API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

QUEUE_CONNECTION=sync
CACHE_STORE=database
SESSION_DRIVER=database

SANCTUM_EXPIRATION=10080
```

`APP_KEY` todavía está vacío: se genera en el paso 7. No lo completes a mano.

### Qué significa cada grupo

| Variable | Para qué sirve en este proyecto |
| --- | --- |
| `APP_NAME` | Nombre del servicio. |
| `APP_ENV=local` | Entorno de desarrollo. No lo pongas en `production` en clase. |
| `APP_DEBUG=true` | Muestra errores detallados. Útil para estudiar; no lo dejes así en un servidor público. |
| `APP_URL` | URL pública local. **Tiene que coincidir con el host y puerto** en los que arranques el servidor (pasos 11 y 12). |
| `APP_KEY` | Clave de cifrado. Todavía vacía: se genera en el paso 7. |
| `DB_CONNECTION=sqlite` | Base en un archivo. No necesita usuario ni password. |
| `QUEUE_CONNECTION=sync` | Los jobs (si hubiera) se ejecutan al instante. Este SSO no usa colas. |
| `CACHE_STORE=database` / `SESSION_DRIVER=database` | Cache y sesión en tablas. Las crea la migración del paso 9. |
| `SANCTUM_EXPIRATION=10080` | Los tokens vencen a los 7 días (el valor está en **minutos**). |

El resto de variables del `.env.example` (`MAIL_*`, `AWS_*`, `REDIS_*`, etc.) podés dejarlas como están: este microservicio no envía mails ni usa Redis.

### Si preferís MySQL (opcional)

Solo si ya tenés MySQL/MariaDB y querés usarlo. Si no, saltá este bloque y seguí con SQLite.

1. Creá una base vacía. El nombre **no** puede coincidir con el de otra app del curso (evitá `laravel`, `catalogo`, `blog`). Ejemplo: `sso_app`.

```sql
CREATE DATABASE sso_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. En `.env` cambiá:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sso_app
DB_USERNAME=root
DB_PASSWORD=
```

3. Completá `DB_USERNAME` y `DB_PASSWORD` con los de **tu** instalación (XAMPP suele ser `root` y password vacío; Laragon/Herd pueden ser distintos).
4. Si el puerto `3306` ya lo usa otro MySQL, cambiá `DB_PORT` al que te indique el gestor (por ejemplo `3307`).

Nunca copies el `.env` de un repo al otro: cada proyecto necesita su propia `APP_KEY` y su propia base.

---

## Paso 7. Generar la clave de la aplicación

```bash
php artisan key:generate
```

Esto escribe `APP_KEY=base64:...` dentro de tu `.env`. Sin esa clave Laravel no arranca (error *No application encryption key has been specified*).

No compartas ni commitees esa clave.

---

## Paso 8. Crear el archivo de SQLite (si usás SQLite)

En la raíz del proyecto, creá el archivo de base si no existe.

**Windows (PowerShell):**

```powershell
if (-not (Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
```

**macOS / Linux:**

```bash
touch database/database.sqlite
```

Si usás MySQL (paso 6, bloque opcional), saltá este paso: la base ya la creaste con `CREATE DATABASE`.

---

## Paso 9. Correr las migraciones

```bash
php artisan migrate
```

Esto crea las tablas `users`, `sessions`, `cache`, `personal_access_tokens`, etc.

Si te pregunta si querés correrlas, confirmá con `yes`.

### Si `migrate` falla

| Mensaje aproximado | Qué hacer |
| --- | --- |
| `could not find driver` (sqlite) | Habilitá `pdo_sqlite` en `php.ini` y **cerrá y reabrí** la terminal. |
| `Unknown database '...'` | Creá la base MySQL del paso 6. |
| `Access denied for user` | Revisá `DB_USERNAME` / `DB_PASSWORD`. |
| `SQLSTATE[HY000] [2002]` | MySQL no está corriendo, o el puerto no es `3306`. |
| Tablas ya existen | Si es un intento anterior roto: `php artisan migrate:fresh --seed` (**borra datos**). |

Después de cambiar el `.env`, si algo “no toma” el valor nuevo:

```bash
php artisan config:clear
```

---

## Paso 10. Cargar usuarios de prueba (opcional)

```bash
php artisan db:seed
```

Crea 10 usuarios. La contraseña de **todos** es `password`. Los emails son aleatorios (Faker). Para verlos:

```bash
php artisan tinker --execute "App\Models\User::query()->get(['id','name','email'])->each(fn ($u) => print($u->id.' '.$u->email.PHP_EOL));"
```

También podés no usar el seeder y registrarte vos con `POST /api/v1/auth/register` (paso 13).

---

## Paso 11. Arrancar el servidor

En la raíz del proyecto, **dejá esta terminal abierta**:

```bash
php artisan serve
```

Deberías ver algo como:

```text
INFO  Server running on [http://127.0.0.1:8000]
```

1. Cerrar esa ventana **apaga** el SSO.
2. Abrí el navegador en `http://127.0.0.1:8000/`. Tiene que devolver JSON de bienvenida (`"service": "SSO Auth API"`).
3. Health check del framework: `http://127.0.0.1:8000/up`.

Equivalente:

```bash
composer run dev
```

Ese script también ejecuta `php artisan serve`.

Si el puerto 8000 **ya está ocupado**, no sigas insistiendo: andá al **paso 12**.

---

## Paso 12. Evitar conflictos de puerto (muy importante en clase)

Laravel usa **el puerto 8000** por defecto. Si ya tenés **otra** app Laravel, otro `php artisan serve`, Herd, Valet, o cualquier proceso en el mismo puerto, vas a ver:

```text
Failed to listen on 127.0.0.1:8000 (reason: Address already in use)
```

o, en Windows:

```text
Failed to listen on 127.0.0.1:8000 (reason: An attempt was made to access a socket in a way forbidden by its access permissions)
```

Dos proyectos **no pueden** escuchar el mismo puerto al mismo tiempo. La solución no es apagar todo: es **asignar un puerto distinto a cada app**.

### 12.1. Solución recomendada: levantar este SSO en otro puerto

No apagues la otra app si la necesitás. Levantá el SSO en **8001** (o el que esté libre):

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

Actualizá **también** el `.env` para que las URLs generadas coincidan:

```dotenv
APP_URL=http://127.0.0.1:8001
```

Después de cambiar `APP_URL`:

1. Guardá el archivo.
2. Ejecutá `php artisan config:clear`.
3. Si el servidor ya estaba corriendo, frenalo con `Ctrl+C` y volvé a ejecutarlo con el `--port` nuevo.

Puertos típicos para no pisarse en la materia:

| App | Puerto sugerido | Comando |
| --- | --- | --- |
| Primera Laravel (otra práctica) | `8000` | `php artisan serve` |
| **Este SSO** | `8001` | `php artisan serve --port=8001` |
| Tercera app (catálogo, blog, tienda, …) | `8002` | `php artisan serve --port=8002` |
| Frontend Vite / npm | `5173` | no lo toques; **no es este repo** |
| MySQL | `3306` | no es HTTP; no lo uses en `artisan serve` |
| Apache (XAMPP) | `80` / `443` | distinto de `artisan serve`; pueden convivir |

Cuando consumas el SSO desde **otra** app, apuntá al host y puerto **reales**, por ejemplo `http://127.0.0.1:8001/api/v1/auth/login`.

### 12.2. Averiguar qué está usando el puerto 8000

**Windows (PowerShell):**

```powershell
netstat -ano | findstr :8000
```

En la última columna aparece el **PID**. Para ver el programa (reemplazá `12345` por el PID real):

```powershell
tasklist /FI "PID eq 12345"
```

**macOS / Linux:**

```bash
lsof -i :8000
```

### 12.3. Liberar el puerto (solo si querés seguir en 8000)

1. Andá a la terminal donde corre el otro `php artisan serve` y presioná `Ctrl+C`.
2. Si no encontrás esa terminal, en Windows (reemplazá el PID):

```powershell
taskkill /PID 12345 /F
```

En macOS / Linux:

```bash
kill 12345
```

No mates procesos que no identifiques (MySQL, Cursor, el navegador, el sistema). Si no estás seguro, usá el puerto `8001` (apartado 12.1).

### 12.4. XAMPP / Apache / Herd

- **XAMPP Apache** escucha en el `80`, no en el `8000`. Podés tener Apache y `php artisan serve` al mismo tiempo.
- No sirvas esta API copiando la carpeta a `htdocs` a menos que el docente lo pida: el flujo de clase es `php artisan serve`.
- **Laravel Herd / Valet** asignan un dominio tipo `sso-app.test`. Si lo usás, poné ese valor en `APP_URL` y no hace falta `artisan serve`.

### 12.5. Dos (o más) proyectos a la vez

Patrón de clase:

1. Terminal A → carpeta del SSO → `php artisan serve --port=8001`
2. Terminal B → carpeta de la otra app → `php artisan serve --port=8002`
3. Cada `.env` con su propio `APP_URL` y su propia `APP_KEY`.
4. Cada proyecto con su propia base (`database.sqlite` distinto, o `DB_DATABASE` distinto en MySQL).

Cada terminal tiene que estar parada **dentro de su propio proyecto**. Si corrés `php artisan serve` desde la carpeta equivocada, vas a estar sirviendo **otra** app aunque el puerto esté bien.

---

## Paso 13. Comprobar que la API responde

Con el servidor en marcha. Si usaste el puerto `8001`, reemplazá `8000` en todas las URLs.

En Windows, usá `curl.exe` (si escribís solo `curl` en PowerShell a veces se ejecuta otro comando).

### 13.1. Welcome

```bash
curl.exe http://127.0.0.1:8000/ -H "Accept: application/json"
```

Tenés que ver `"service": "SSO Auth API"`. Si ves HTML de **otro** Laravel, estás pegándole al proyecto equivocado (paso 12.5).

**macOS / Linux:** el mismo comando, pero `curl` en lugar de `curl.exe`.

### 13.2. Registro

**Windows (PowerShell), en una sola línea:**

```powershell
curl.exe -X POST http://127.0.0.1:8000/api/v1/auth/register -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"name\":\"Ada Lovelace\",\"email\":\"ada@example.com\",\"password\":\"password\",\"password_confirmation\":\"password\",\"device\":\"clase-local\"}"
```

**macOS / Linux:**

```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Ada Lovelace","email":"ada@example.com","password":"password","password_confirmation":"password","device":"clase-local"}'
```

Guardá el `token` de la respuesta.

### 13.3. Login

```powershell
curl.exe -X POST http://127.0.0.1:8000/api/v1/auth/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"ada@example.com\",\"password\":\"password\",\"device\":\"clase-local\"}"
```

### 13.4. Check (reemplazá `PEGA_EL_TOKEN`)

```powershell
curl.exe http://127.0.0.1:8000/api/v1/auth/check -H "Accept: application/json" -H "Authorization: Bearer PEGA_EL_TOKEN"
```

### 13.5. Logout

```powershell
curl.exe -X POST http://127.0.0.1:8000/api/v1/auth/logout -H "Accept: application/json" -H "Authorization: Bearer PEGA_EL_TOKEN"
```

| Método | Ruta | Auth |
| --- | --- | --- |
| `GET` | `/` | No |
| `POST` | `/api/v1/auth/register` | No |
| `POST` | `/api/v1/auth/login` | No |
| `POST` | `/api/v1/auth/logout` | Bearer |
| `GET` | `/api/v1/auth/check` | Bearer |
| `GET` | `/up` | No |

Detalle de bodies, validaciones y errores: **[SSO-API.md](SSO-API.md)**.

El login tiene **rate limit**: 5 intentos por minuto por email + IP. Si te responde `429`, esperá un minuto. La API en general permite 60 requests/minuto.

---

## Paso 14. Correr los tests (opcional, recomendado)

```bash
php artisan test --compact
```

Solo autenticación:

```bash
php artisan test --compact tests/Feature/Http/Controllers/API/V1/AuthControllerTest.php
```

Los tests usan SQLite en memoria; no tocan tu `.env` de desarrollo.

---

## Receta rápida (cuando ya lo hiciste una vez)

**Windows (PowerShell):**

```powershell
git clone https://github.com/yarielsulroca/EducaIT2026.git
cd EducaIT2026
cd "clase 8- laravel SSO\sso-app"
composer install
copy .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item database\database.sqlite -ItemType File }
php artisan migrate --seed
php artisan serve --port=8001
```

Acordate de poner `APP_URL=http://127.0.0.1:8001` en el `.env` si usás el puerto 8001.

**macOS / Linux:** el `copy` es `cp .env.example .env` y el archivo SQLite se crea con `touch database/database.sqlite`.

Atajo del propio Composer (instala, copia `.env` si falta, genera la key y migra):

```bash
composer run setup
```

Después igual tenés que arrancar el servidor (`php artisan serve` o `--port=8001`).

---

## Problemas frecuentes

| Síntoma | Causa típica | Qué probar |
| --- | --- | --- |
| `No application encryption key` | Falta `APP_KEY` | Paso 7: `php artisan key:generate` |
| `vendor/autoload.php` not found | No corriste Composer | Paso 4: `composer install` |
| Puerto en uso | Otra app en `8000` | Paso 12: `--port=8001` y actualizar `APP_URL` |
| `404` en `/api/v1/...` | Servidor de **otro** proyecto, o falta el prefijo `/api` | Confirmá que el welcome JSON dice `SSO Auth API` |
| `401` en check/logout | Token mal copiado, expirado o ya se hizo logout | Login de nuevo; header `Authorization: Bearer ...` |
| `422` | Validación | Password mínimo 8, `password_confirmation` en register, email único |
| `429` | Demasiados intentos de login | Esperá 1 minuto |
| CORS en el navegador | Un frontend en otro origen llama a la API | En local Laravel suele permitir `/api/*` |
| Cambié el `.env` y no pasa nada | Config cacheada | `php artisan config:clear` |

Para ver la config efectiva:

```bash
php artisan config:show app.url
php artisan config:show database.default
php artisan route:list --path=api
```

---

## Qué sigue

- Contratos, ejemplos y consumo desde otro repo Laravel: **[SSO-API.md](SSO-API.md)**.
- Este servicio **no** implementa OAuth2/OpenID Connect (Passport), refresh tokens, reset de password ni roles. Eso se discute en clase como evolución de la arquitectura.

Si algo de este README no coincide con lo que ves en tu máquina, priorizá lo que indique el docente y el archivo `.env.example` del commit que estés usando.
