<?php

declare(strict_types=1);

namespace Tienda\Controllers\Admin;

use InvalidArgumentException;
use Tienda\Services\ProductService;
use Tienda\Support\Auth;
use Tienda\Support\Csrf;
use Tienda\Support\Flash;
use Tienda\Support\View;

/**
 * CRUD de productos en el panel admin.
 */
final class ProductController
{
    public function __construct(private readonly ProductService $products)
    {
    }

    /**
     * Lista todos los productos.
     */
    public function index(): void
    {
        Auth::requireLogin();

        View::render('admin/products/index', [
            'title' => 'Productos',
            'products' => $this->products->listAll(),
            'flash' => Flash::get(),
        ], 'layouts/admin');
    }

    /**
     * Formulario de alta.
     */
    public function create(): void
    {
        Auth::requireLogin();

        View::render('admin/products/form', [
            'title' => 'Nuevo producto',
            'product' => null,
            'flash' => Flash::get(),
        ], 'layouts/admin');
    }

    /**
     * Guarda un producto nuevo (POST).
     */
    public function store(): void
    {
        Auth::requireLogin();
        $this->assertCsrf();

        try {
            $this->products->create($_POST);
            Flash::set('success', 'Producto creado correctamente.');
            header('Location: /admin/products');
            exit;
        } catch (InvalidArgumentException $e) {
            Flash::set('error', $e->getMessage());
            header('Location: /admin/products/create');
            exit;
        }
    }

    /**
     * Formulario de edición.
     */
    public function edit(int $id): void
    {
        Auth::requireLogin();

        try {
            $product = $this->products->get($id);
        } catch (InvalidArgumentException $e) {
            Flash::set('error', $e->getMessage());
            header('Location: /admin/products');
            exit;
        }

        View::render('admin/products/form', [
            'title' => 'Editar producto',
            'product' => $product,
            'flash' => Flash::get(),
        ], 'layouts/admin');
    }

    /**
     * Actualiza un producto (POST).
     */
    public function update(int $id): void
    {
        Auth::requireLogin();
        $this->assertCsrf();

        try {
            $this->products->update($id, $_POST);
            Flash::set('success', 'Producto actualizado correctamente.');
            header('Location: /admin/products');
            exit;
        } catch (InvalidArgumentException $e) {
            Flash::set('error', $e->getMessage());
            header('Location: /admin/products/edit?id=' . $id);
            exit;
        }
    }

    /**
     * Elimina un producto (POST).
     */
    public function destroy(int $id): void
    {
        Auth::requireLogin();
        $this->assertCsrf();

        try {
            $this->products->delete($id);
            Flash::set('success', 'Producto eliminado.');
        } catch (InvalidArgumentException $e) {
            Flash::set('error', $e->getMessage());
        }

        header('Location: /admin/products');
        exit;
    }

    /**
     * Valida CSRF o corta con 419.
     */
    private function assertCsrf(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'Token CSRF inválido.';
            exit;
        }
    }
}
