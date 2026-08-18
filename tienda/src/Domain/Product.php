<?php

declare(strict_types=1);

namespace Tienda\Domain;

/**
 * Entidad Producto (capa de dominio).
 * Representa un registro de la tabla `productos`.
 */
final class Product
{
    public function __construct(
        public readonly ?int $id,
        public string $nombre,
        public string $descripcion,
        public float $precio,
        public int $stock,
        public ?string $imagenUrl,
        public bool $activo,
        public ?string $creadoEn = null,
        public ?string $actualizadoEn = null,
    ) {
    }

    /**
     * Crea un Producto a partir de una fila asociativa de PDO.
     *
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            nombre: (string) $row['nombre'],
            descripcion: (string) ($row['descripcion'] ?? ''),
            precio: (float) $row['precio'],
            stock: (int) $row['stock'],
            imagenUrl: isset($row['imagen_url']) && $row['imagen_url'] !== ''
                ? (string) $row['imagen_url']
                : null,
            activo: (bool) $row['activo'],
            creadoEn: isset($row['creado_en']) ? (string) $row['creado_en'] : null,
            actualizadoEn: isset($row['actualizado_en']) ? (string) $row['actualizado_en'] : null,
        );
    }

    /**
     * Precio formateado para mostrar en vistas (ARS).
     */
    public function precioFormateado(): string
    {
        return '$' . number_format($this->precio, 2, ',', '.');
    }
}
