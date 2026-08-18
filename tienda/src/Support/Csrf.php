<?php

declare(strict_types=1);

namespace Tienda\Support;

/**
 * CSRF token simple para formularios POST del admin.
 */
final class Csrf
{
    /**
     * Genera (o reutiliza) el token de la sesión.
     */
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf'];
    }

    /**
     * Campo hidden listo para pegar en un form.
     */
    public static function field(): string
    {
        $token = self::token();

        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Valida el token recibido por POST.
     */
    public static function validate(?string $token): bool
    {
        $sessionToken = $_SESSION['_csrf'] ?? '';

        return is_string($token)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $token);
    }
}
