<?php

namespace App\Domain\Producto\Repositories;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;

interface ProductoRepository
{
    /**
     * @return list<Producto>
     */
    public function all(): array;

    public function find(int $id): ?Producto;

    /**
     * @throws ProductoNotFoundException
     */
    public function findOrFail(int $id): Producto;

    public function save(Producto $producto): Producto;

    /**
     * @throws ProductoNotFoundException
     */
    public function delete(int $id): void;
}
