<?php

use App\Infrastructure\Http\Controllers\Api\V1\ProductoController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function (): void {
    Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');

    Route::middleware('sso.auth')->group(function (): void {
        Route::post('productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::put('productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::patch('productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    });
});
