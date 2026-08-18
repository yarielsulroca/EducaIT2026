<?php

declare(strict_types=1);

namespace Tienda\Support;

/**
 * Autenticación simple del panel admin (sesión + .env).
 */
final class Auth
{
    /**
     * Indica si hay un admin logueado.
     */
    public static function check(): bool
    {
        return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
    }

    /**
     * Intenta login contra ADMIN_USER / ADMIN_PASS del .env.
     */
    public static function attempt(string $user, string $pass): bool
    {
        $validUser = $_ENV['ADMIN_USER'] ?? 'admin';
        $validPass = $_ENV['ADMIN_PASS'] ?? 'admin123';

        if (hash_equals($validUser, $user) && hash_equals($validPass, $pass)) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_user'] = $user;

            return true;
        }

        return false;
    }

    /**
     * Cierra la sesión de admin.
     */
    public static function logout(): void
    {
        unset($_SESSION['admin_logged'], $_SESSION['admin_user']);
    }

    /**
     * Bloquea acceso si no hay login (redirige a /admin/login).
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /admin/login');
            exit;
        }
    }
}
