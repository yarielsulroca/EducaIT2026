<?php

namespace App\Application\Producto;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Repositories\ProductoRepository;

class CreateProductoUseCase
{
    public function __construct(private ProductoRepository $productos) {}

    public function handle(ProductoData $data): Producto
    {
        return $this->productos->save(new Producto(
            id: null,
            nombre: $data->nombre,
            descripcion: $data->descripcion,
            precio: $data->precio,
            stock: $data->stock,
            peso: $data->peso,
        ));
    }
}
