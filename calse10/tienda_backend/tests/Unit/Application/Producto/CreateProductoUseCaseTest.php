<?php

use App\Application\Producto\CreateProductoUseCase;
use App\Application\Producto\ProductoData;
use App\Domain\Producto\Exceptions\InvalidProductoException;
use Tests\Fakes\InMemoryProductoRepository;

it('creates a product and assigns an id', function () {
    $repository = new InMemoryProductoRepository;
    $useCase = new CreateProductoUseCase($repository);

    $producto = $useCase->handle(new ProductoData(
        nombre: 'Café en grano',
        descripcion: 'Bolsa de 1kg',
        precio: '99.99',
        stock: 10,
        peso: '1.00',
    ));

    expect($producto->id)->toBe(1)
        ->and($producto->nombre)->toBe('Café en grano')
        ->and($producto->descripcion)->toBe('Bolsa de 1kg')
        ->and($producto->precio)->toBe('99.99')
        ->and($producto->stock)->toBe(10)
        ->and($producto->peso)->toBe('1.00');

    expect($repository->find(1)?->nombre)->toBe('Café en grano');
});

it('rejects a price that contains letters', function () {
    $useCase = new CreateProductoUseCase(new InMemoryProductoRepository);

    $useCase->handle(new ProductoData(
        nombre: 'Café',
        descripcion: 'Bolsa',
        precio: '10pesos',
        stock: 4,
        peso: null,
    ));
})->throws(InvalidProductoException::class, 'El precio no puede contener letras.');
