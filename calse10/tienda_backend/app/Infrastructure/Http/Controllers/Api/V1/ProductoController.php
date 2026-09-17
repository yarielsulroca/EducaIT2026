<?php

namespace App\Infrastructure\Http\Controllers\Api\V1;

use App\Application\Producto\CreateProductoUseCase;
use App\Application\Producto\DeleteProductoUseCase;
use App\Application\Producto\GetProductoUseCase;
use App\Application\Producto\ListProductosUseCase;
use App\Application\Producto\ProductoData;
use App\Application\Producto\UpdateProductoUseCase;
use App\Http\Controllers\Controller;
use App\Infrastructure\Http\Requests\StoreProductoRequest;
use App\Infrastructure\Http\Requests\UpdateProductoRequest;
use App\Infrastructure\Http\Resources\ProductoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function index(ListProductosUseCase $listProductos): AnonymousResourceCollection
    {
        return ProductoResource::collection($listProductos->handle());
    }

    public function store(StoreProductoRequest $request, CreateProductoUseCase $createProducto): JsonResponse
    {
        $producto = $createProducto->handle(
            ProductoData::fromArray($request->safe()->only([
                'nombre',
                'descripcion',
                'precio',
                'stock',
                'peso',
            ])),
        );

        return ProductoResource::make($producto)
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $producto, GetProductoUseCase $getProducto): ProductoResource
    {
        return ProductoResource::make($getProducto->handle($producto));
    }

    public function update(UpdateProductoRequest $request, int $producto, UpdateProductoUseCase $updateProducto): ProductoResource
    {
        return ProductoResource::make($updateProducto->handle(
            $producto,
            ProductoData::fromArray($request->safe()->only([
                'nombre',
                'descripcion',
                'precio',
                'stock',
                'peso',
            ])),
        ));
    }

    public function destroy(int $producto, DeleteProductoUseCase $deleteProducto): Response
    {
        $deleteProducto->handle($producto);

        return response()->noContent();
    }
}
