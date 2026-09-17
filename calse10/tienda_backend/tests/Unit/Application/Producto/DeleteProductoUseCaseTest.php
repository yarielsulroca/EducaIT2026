<?php

use App\Application\Producto\DeleteProductoUseCase;
use App\Domain\Producto\Entities\Producto;
use App\Domain\Producto\Exceptions\ProductoNotFoundException;
use Tests\Fakes\InMemoryProductoRepository;

it('removes the stored product', function () {
    $repository = new InMemoryProductoRepository([
        1 => new Producto(1, 'Azúcar', '1kg', '5.00', 3, null),
    ]);

    (new DeleteProductoUseCase($repository))->handle(1);

    expect($repository->find(1))->toBeNull();
});

it('throws when deleting a missing product', function () {
    $useCase = new DeleteProductoUseCase(new InMemoryProductoRepository);

    $useCase->handle(99);
})->throws(ProductoNotFoundException::class);
