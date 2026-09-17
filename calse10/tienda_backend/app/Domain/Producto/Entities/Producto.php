<?php

namespace App\Domain\Producto\Entities;

use App\Domain\Producto\Exceptions\InvalidProductoException;

final readonly class Producto
{
    public function __construct(
        public ?int $id,
        public string $nombre,
        public string $descripcion,
        public string $precio,
        public int $stock,
        public ?string $peso,
    ) {
        self::assertPrecio($precio);
        self::assertStock($stock);
    }

    public function withId(int $id): self
    {
        return new self(
            id: $id,
            nombre: $this->nombre,
            descripcion: $this->descripcion,
            precio: $this->precio,
            stock: $this->stock,
            peso: $this->peso,
        );
    }

    /**
     * Stock 0 significa agotado, no que el producto dejó de existir.
     */
    public function estaAgotado(): bool
    {
        return $this->stock === 0;
    }

    public function tieneStockBajo(): bool
    {
        return $this->stock > 0 && $this->stock <= 10;
    }

    private static function assertPrecio(string $precio): void
    {
        if (preg_match('/[A-Za-z]/', $precio) === 1) {
            throw InvalidProductoException::precioConLetras();
        }

        if (! is_numeric($precio) || (float) $precio <= 0) {
            throw InvalidProductoException::precioNoMayorQueCero();
        }
    }

    private static function assertStock(int $stock): void
    {
        if ($stock < 0) {
            throw InvalidProductoException::stockNegativo();
        }
    }
}
