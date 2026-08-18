<?php

declare(strict_types=1);

namespace Tienda\Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Conexión PDO a MySQL (singleton simple).
 * Lee credenciales desde variables de entorno (.env).
 */
final class Database
{
    private static ?PDO $connection = null;

    /**
     * Devuelve una única conexión PDO reutilizable.
     *
     * @throws RuntimeException Si no se puede conectar.
     */
    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = $_ENV['DB_HOST'] ?? 'localhost';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $name = $_ENV['DB_NAME'] ?? 'tienda1';
        $user = $_ENV['DB_USER'] ?? 'root';
        $pass = $_ENV['DB_PASS'] ?? '';

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

        try {
            self::$connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException('No se pudo conectar a la base de datos: ' . $e->getMessage(), 0, $e);
        }

        return self::$connection;
    }
}
