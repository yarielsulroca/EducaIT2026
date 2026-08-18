<?php

use Tienda\Support\View;

/** @var string $content */
/** @var string $title */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Tienda') ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a class="brand" href="/"><?= View::e($_ENV['APP_NAME'] ?? 'Tienda') ?></a>
            <nav class="nav">
                <a href="/">Productos</a>
                <a href="/admin/login">Admin</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">Proyecto CRUD en capas — PHP + Composer (sin framework)</div>
    </footer>
</body>
</html>
