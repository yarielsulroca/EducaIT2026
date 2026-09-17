<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;
use App\Domain\Producto\Repositories\ProductoRepository;

class EloquentProductoRepository implements ProductoRepository
{
    /**
     * @return list<Producto>
     */
    public function all(): array
    {
        return ProductoModel::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (ProductoModel $model): Producto => $this->toDomain($model))
            ->values()
            ->all();
    }

    public function find(int $id): ?Producto
    {
        $model = ProductoModel::query()->find($id);

        return $model instanceof ProductoModel ? $this->toDomain($model) : null;
    }

    public function findOrFail(int $id): Producto
    {
        $producto = $this->find($id);

        if ($producto === null) {
            throw new ProductoNotFoundException($id);
        }

        return $producto;
    }

    public function save(Producto $producto): Producto
    {
        $model = $this->resolveModel($producto);

        $model->fill([
            'nombre' => $producto->nombre,
            'descripcion' => $producto->descripcion,
            'precio' => $producto->precio,
            'stock' => $producto->stock,
            'peso' => $producto->peso,
        ]);

        $model->save();

        return $this->toDomain($model->refresh());
    }

    public function delete(int $id): void
    {
        $model = ProductoModel::query()->find($id);

        if (! $model instanceof ProductoModel) {
            throw new ProductoNotFoundException($id);
        }

        $model->delete();
    }

    private function resolveModel(Producto $producto): ProductoModel
    {
        if ($producto->id === null) {
            return new ProductoModel;
        }

        $model = ProductoModel::query()->find($producto->id);

        if (! $model instanceof ProductoModel) {
            throw new ProductoNotFoundException($producto->id);
        }

        return $model;
    }

    private function toDomain(ProductoModel $model): Producto
    {
        return new Producto(
            id: (int) $model->id,
            nombre: $model->nombre,
            descripcion: (string) $model->descripcion,
            precio: (string) $model->precio,
            stock: (int) $model->stock,
            peso: $model->peso === null ? null : (string) $model->peso,
        );
    }
}
