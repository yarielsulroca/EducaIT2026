<?php

use Tienda\Support\Auth;
use Tienda\Support\Csrf;
use Tienda\Support\View;

/** @var string $content */
/** @var string $title */
/** @var array{type:string,message:string}|null $flash */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Admin') ?> | Panel</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <a class="brand" href="/admin/products">Panel Admin</a>
            <nav class="nav">
                <a href="/">Ver tienda</a>
                <?php if (Auth::check()): ?>
                    <a href="/admin/products">Productos</a>
                    <form method="post" action="/admin/logout" style="display:inline;">
                        <?= Csrf::field() ?>
                        <button class="btn btn-secondary btn-sm" type="submit">Salir</button>
                    </form>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= View::e($flash['type']) ?>">
                <?= View::e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</body>
</html>
