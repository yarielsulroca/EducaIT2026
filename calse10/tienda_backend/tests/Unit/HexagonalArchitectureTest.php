<?php

arch('the domain layer does not depend on Laravel or outer layers')
    ->expect('App\Domain')
    ->not->toUse(['Illuminate', 'App\Application', 'App\Infrastructure']);

arch('the application layer does not depend on infrastructure or HTTP')
    ->expect('App\Application')
    ->not->toUse(['App\Infrastructure', 'Illuminate\Database\Eloquent', 'Illuminate\Http']);

arch('producto repositories in infrastructure implement the domain port')
    ->expect('App\Infrastructure\Persistence\Eloquent\EloquentProductoRepository')
    ->toImplement('App\Domain\Producto\Repositories\ProductoRepository');
