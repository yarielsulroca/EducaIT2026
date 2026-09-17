<?php

use App\Application\Producto\ProductoData;
use App\Application\Producto\UpdateProductoUseCase;
use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;
use Tests\Fakes\InMemoryProductoRepository;

it('updates the stored product', function () {
    $repository = new InMemoryProductoRepository([
        1 => new Producto(1, 'Café molido', 'Tueste suave', '30.00', 2, '0.25'),
    ]);

    $producto = (new UpdateProductoUseCase($repository))->handle(1, new ProductoData(
        nombre: 'Café molido premium',
        descripcion: 'Tueste medio',
        precio: '45.00',
        stock: 20,
        peso: '0.25',
    ));

    expect($producto->nombre)->toBe('Café molido premium')
        ->and($producto->stock)->toBe(20)
        ->and($repository->find(1)?->nombre)->toBe('Café molido premium');
});

it('throws when updating a missing product', function () {
    $useCase = new UpdateProductoUseCase(new InMemoryProductoRepository);

    $useCase->handle(99, new ProductoData(
        nombre: 'Café',
        descripcion: 'Bolsa',
        precio: '10.00',
        stock: 1,
        peso: null,
    ));
})->throws(ProductoNotFoundException::class);
