<?php

use App\Application\Producto\ListProductosUseCase;
use App\Domain\Producto\Entities\Producto;
use Tests\Fakes\InMemoryProductoRepository;

it('returns products newest first', function () {
    $repository = new InMemoryProductoRepository([
        1 => new Producto(1, 'Antiguo', 'Uno', '1.00', 1, null),
        2 => new Producto(2, 'Nuevo', 'Dos', '2.00', 2, null),
    ]);

    $productos = (new ListProductosUseCase($repository))->handle();

    expect($productos)->toHaveCount(2)
        ->and($productos[0]->nombre)->toBe('Nuevo')
        ->and($productos[1]->nombre)->toBe('Antiguo');
});

it('returns an empty list when there are no products', function () {
    $productos = (new ListProductosUseCase(new InMemoryProductoRepository))->handle();

    expect($productos)->toBe([]);
});
