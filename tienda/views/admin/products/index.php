<?php

use Tienda\Domain\Product;
use Tienda\Support\Csrf;
use Tienda\Support\View;

/** @var list<Product> $products */
?>
<section class="panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
        <h1 style="margin:0;">Productos</h1>
        <a class="btn" href="/admin/products/create">Nuevo producto</a>
    </div>

    <?php if ($products === []): ?>
        <p class="empty" style="margin-top:1rem;">No hay productos. Creá el primero.</p>
    <?php else: ?>
        <div style="overflow-x:auto;margin-top:1rem;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product->id ?></td>
                            <td>
                                <strong><?= View::e($product->nombre) ?></strong><br>
                                <small><?= View::e(mb_strimwidth($product->descripcion, 0, 80, '...')) ?></small>
                            </td>
                            <td><?= View::e($product->precioFormateado()) ?></td>
                            <td><?= (int) $product->stock ?></td>
                            <td>
                                <?php if ($product->activo): ?>
                                    <span class="badge badge-on">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-off">Oculto</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <a class="btn btn-secondary btn-sm" href="/admin/products/edit?id=<?= (int) $product->id ?>">Editar</a>
                                <form method="post" action="/admin/products/delete" onsubmit="return confirm('¿Eliminar producto?');">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $product->id ?>">
                                    <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
