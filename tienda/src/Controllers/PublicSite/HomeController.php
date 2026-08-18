<?php

declare(strict_types=1);

namespace Tienda\Controllers\PublicSite;

use Tienda\Services\ProductService;
use Tienda\Support\View;

/**
 * Controlador de la parte pública (landing).
 */
final class HomeController
{
    public function __construct(private readonly ProductService $products)
    {
    }

    /**
     * Landing page: lista productos activos.
     */
    public function index(): void
    {
        View::render('public/home', [
            'title' => 'Tienda',
            'products' => $this->products->listPublic(),
        ], 'layouts/public');
    }
}
