<?php

namespace App\Application\Producto;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Repositories\ProductoRepository;

class GetProductoUseCase
{
    public function __construct(private ProductoRepository $productos) {}

    public function handle(int $id): Producto
    {
        return $this->productos->findOrFail($id);
    }
}
