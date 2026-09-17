<?php

namespace App\Application\Producto;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Repositories\ProductoRepository;

class UpdateProductoUseCase
{
    public function __construct(private ProductoRepository $productos) {}

    public function handle(int $id, ProductoData $data): Producto
    {
        $this->productos->findOrFail($id);

        return $this->productos->save(new Producto(
            id: $id,
            nombre: $data->nombre,
            descripcion: $data->descripcion,
            precio: $data->precio,
            stock: $data->stock,
            peso: $data->peso,
        ));
    }
}
