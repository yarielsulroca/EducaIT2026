<?php

namespace App\Domain\Producto\Exceptions;

use Exception;

class InvalidProductoException extends Exception
{
    public static function precioConLetras(): self
    {
        return new self('El precio no puede contener letras.');
    }

    public static function precioNoMayorQueCero(): self
    {
        return new self('El precio debe ser mayor que 0.');
    }

    public static function stockNegativo(): self
    {
        return new self('El stock no puede ser negativo.');
    }
}
