<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use Tienda\Config\Database;
use Tienda\Controllers\Admin\AuthController;
use Tienda\Controllers\Admin\ProductController;
use Tienda\Controllers\PublicSite\HomeController;
use Tienda\Repositories\ProductRepository;
use Tienda\Services\ProductService;
use Tienda\Support\Router;

/**
 * Front Controller único (public/index.php).
 * Todas las URLs pasan por acá gracias al router del servidor embebido.
 */

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pdo = Database::connection();
$productService = new ProductService(new ProductRepository($pdo));

$home = new HomeController($productService);
$auth = new AuthController();
$adminProducts = new ProductController($productService);

$router = new Router();

// Público
$router->get('/', [$home, 'index']);

// Auth admin
$router->get('/admin/login', [$auth, 'showLogin']);
$router->post('/admin/login', [$auth, 'login']);
$router->post('/admin/logout', [$auth, 'logout']);

// CRUD productos (admin)
$router->get('/admin', static function () {
    header('Location: /admin/products');
    exit;
});
$router->get('/admin/products', [$adminProducts, 'index']);
$router->get('/admin/products/create', [$adminProducts, 'create']);
$router->post('/admin/products', [$adminProducts, 'store']);
$router->get('/admin/products/edit', static function () use ($adminProducts): void {
    $id = (int) ($_GET['id'] ?? 0);
    $adminProducts->edit($id);
});
$router->post('/admin/products/update', static function () use ($adminProducts): void {
    $id = (int) ($_POST['id'] ?? 0);
    $adminProducts->update($id);
});
$router->post('/admin/products/delete', static function () use ($adminProducts): void {
    $id = (int) ($_POST['id'] ?? 0);
    $adminProducts->destroy($id);
});

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

$router->dispatch($method, $uri);
