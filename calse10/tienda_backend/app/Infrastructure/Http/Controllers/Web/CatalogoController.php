<?php

namespace App\Infrastructure\Http\Controllers\Web;

use App\Application\Producto\GetProductoUseCase;
use App\Application\Producto\ListProductosUseCase;
use App\Domain\Producto\Entities\Producto;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function index(ListProductosUseCase $listProductos): View
    {
        $productos = $listProductos->handle();

        return view('catalogo.index', [
            'productos' => $productos,
            'total' => count($productos),
        ]);
    }

    public function show(int $producto, GetProductoUseCase $getProducto, ListProductosUseCase $listProductos): View
    {
        $actual = $getProducto->handle($producto);

        $otros = array_values(array_filter(
            $listProductos->handle(),
            fn (Producto $item): bool => $item->id !== $actual->id,
        ));

        return view('catalogo.show', [
            'producto' => $actual,
            'otros' => array_slice($otros, 0, 3),
        ]);
    }
}
