<?php

use App\Application\Producto\GetProductoUseCase;
use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;
use Tests\Fakes\InMemoryProductoRepository;

it('returns the product when it exists', function () {
    $repository = new InMemoryProductoRepository([
        3 => new Producto(3, 'Yerba mate', 'Paquete', '12.30', 8, '0.50'),
    ]);

    $producto = (new GetProductoUseCase($repository))->handle(3);

    expect($producto->id)->toBe(3)
        ->and($producto->nombre)->toBe('Yerba mate');
});

it('returns a product with zero stock instead of treating it as missing', function () {
    $repository = new InMemoryProductoRepository([
        4 => new Producto(4, 'Sal', 'Paquete', '2.00', 0, null),
    ]);

    $producto = (new GetProductoUseCase($repository))->handle(4);

    expect($producto->stock)->toBe(0)
        ->and($producto->estaAgotado())->toBeTrue();
});

it('throws when the product does not exist', function () {
    $useCase = new GetProductoUseCase(new InMemoryProductoRepository);

    $useCase->handle(99);
})->throws(ProductoNotFoundException::class, 'Producto no encontrado.');
