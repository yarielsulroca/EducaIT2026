<?php

use App\Infrastructure\Http\Controllers\Web\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('/productos/{producto}', [CatalogoController::class, 'show'])
    ->whereNumber('producto')
    ->name('catalogo.show');
