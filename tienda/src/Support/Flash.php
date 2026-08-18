<?php

declare(strict_types=1);

namespace Tienda\Support;

/**
 * Mensajes flash en sesión (éxito / error entre redirects).
 */
final class Flash
{
    /**
     * Guarda un mensaje para mostrar en la próxima request.
     */
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Obtiene y elimina el mensaje flash actual.
     *
     * @return array{type: string, message: string}|null
     */
    public static function get(): ?array
    {
        if (!isset($_SESSION['_flash'])) {
            return null;
        }

        $flash = $_SESSION['_flash'];
        unset($_SESSION['_flash']);

        return $flash;
    }
}
