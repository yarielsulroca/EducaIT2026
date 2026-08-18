# Tienda — CRUD de productos (PHP en capas)

Proyecto sencillo **sin framework**: PHP tipado + Composer (`vlucas/phpdotenv`).

## Requisitos
- PHP 8.2+
- Composer
- MySQL/MariaDB (XAMPP) con base `tienda1`
- Usuario `root` sin contraseña

## Instalación (Windows PowerShell)

```powershell
cd C:\Users\sulro\Desktop\EducacionIT\tienda
composer install
```

Crear/actualizar la tabla:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root tienda1 < database\schema.sql
```

## Correr el servidor

```powershell
cd C:\Users\sulro\Desktop\EducacionIT\tienda
php -S localhost:8080 -t public public\router.php
```

- Pública (landing): http://localhost:8080
- Admin: http://localhost:8080/admin/login

Credenciales por defecto (`.env`):
- usuario: `admin`
- contraseña: `admin123`

## Capas

| Carpeta | Rol |
|---------|-----|
| `public/` | Front Controller + assets |
| `src/Controllers` | Reciben request / responden |
| `src/Services` | Reglas de negocio y validación |
| `src/Repositories` | SQL / PDO |
| `src/Domain` | Entidad `Product` |
| `src/Support` | Router, View, Auth, CSRF, Flash |
| `views/` | HTML (PHP templates) |

## Buenas prácticas incluidas
- PDO con prepared statements
- Tipado estricto (`declare(strict_types=1)`)
- Autoload PSR-4
- CSRF en formularios admin
- Escape XSS en vistas (`View::e`)
- Separación público / admin
- Config por `.env` (no hardcodear secretos en código)
