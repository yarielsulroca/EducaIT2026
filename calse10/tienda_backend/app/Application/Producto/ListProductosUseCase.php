<?php

namespace App\Application\Producto;

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Repositories\ProductoRepository;

class ListProductosUseCase
{
    public function __construct(private ProductoRepository $productos) {}

    /**
     * @return list<Producto>
     */
    public function handle(): array
    {
        return $this->productos->all();
    }
}
