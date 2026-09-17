<?php

use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\InvalidProductoException;

it('rejects a price that contains letters', function () {
    new Producto(null, 'Café', 'Bolsa', '10pesos', 4, null);
})->throws(InvalidProductoException::class, 'El precio no puede contener letras.');

it('rejects a price of zero', function () {
    new Producto(null, 'Café', 'Bolsa', '0', 4, null);
})->throws(InvalidProductoException::class, 'El precio debe ser mayor que 0.');

it('rejects a negative price', function () {
    new Producto(null, 'Café', 'Bolsa', '-1.50', 4, null);
})->throws(InvalidProductoException::class, 'El precio debe ser mayor que 0.');

it('still exists when stock is zero', function () {
    $producto = new Producto(7, 'Azúcar', '1kg', '5.00', 0, null);

    expect($producto->id)->toBe(7)
        ->and($producto->stock)->toBe(0)
        ->and($producto->estaAgotado())->toBeTrue();
});
