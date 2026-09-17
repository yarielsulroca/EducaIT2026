<?php

namespace Tests\Fakes;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;
use App\Domain\Producto\Repositories\ProductoRepository;

class InMemoryProductoRepository implements ProductoRepository
{
    /**
     * @param  array<int, Producto>  $items
     */
    public function __construct(private array $items = []) {}

    /**
     * @return list<Producto>
     */
    public function all(): array
    {
        $productos = array_values($this->items);

        usort($productos, fn (Producto $left, Producto $right): int => ($right->id ?? 0) <=> ($left->id ?? 0));

        return $productos;
    }

    public function find(int $id): ?Producto
    {
        return $this->items[$id] ?? null;
    }

    public function findOrFail(int $id): Producto
    {
        return $this->find($id) ?? throw new ProductoNotFoundException($id);
    }

    public function save(Producto $producto): Producto
    {
        if ($producto->id === null) {
            $id = $this->nextId();
            $stored = $producto->withId($id);
            $this->items[$id] = $stored;

            return $stored;
        }

        if (! isset($this->items[$producto->id])) {
            throw new ProductoNotFoundException($producto->id);
        }

        $this->items[$producto->id] = $producto;

        return $producto;
    }

    public function delete(int $id): void
    {
        if (! isset($this->items[$id])) {
            throw new ProductoNotFoundException($id);
        }

        unset($this->items[$id]);
    }

    private function nextId(): int
    {
        if ($this->items === []) {
            return 1;
        }

        return max(array_keys($this->items)) + 1;
    }
}
