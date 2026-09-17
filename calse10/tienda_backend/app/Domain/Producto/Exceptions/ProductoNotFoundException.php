<?php

namespace App\Domain\Producto\Exceptions;

use Exception;

class ProductoNotFoundException extends Exception
{
    public function __construct(public int $productoId)
    {
        parent::__construct('Producto no encontrado.');
    }
}
