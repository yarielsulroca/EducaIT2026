<?php

namespace App\Application\Producto;

use App\Domain\Producto\Repositories\ProductoRepository;

class DeleteProductoUseCase
{
    public function __construct(private ProductoRepository $productos) {}

    public function handle(int $id): void
    {
        $this->productos->delete($id);
    }
}
