<?php

namespace App\Application\Producto;

final readonly class ProductoData
{
    public function __construct(
        public string $nombre,
        public string $descripcion,
        public string $precio,
        public int $stock,
        public ?string $peso,
    ) {}

    /**
     * @param  array{nombre: string, descripcion: string, precio: mixed, stock: mixed, peso?: mixed}  $data
     */
    public static function fromArray(array $data): self
    {
        $peso = $data['peso'] ?? null;

        return new self(
            nombre: $data['nombre'],
            descripcion: $data['descripcion'],
            precio: (string) $data['precio'],
            stock: (int) $data['stock'],
            peso: $peso === null || $peso === '' ? null : (string) $peso,
        );
    }
}
