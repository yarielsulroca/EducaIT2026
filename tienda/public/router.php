<?php

declare(strict_types=1);

/**
 * Router del servidor embebido de PHP.
 * Si el archivo físico existe (css/img), se sirve directo.
 * Si no, todo pasa por el Front Controller.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
