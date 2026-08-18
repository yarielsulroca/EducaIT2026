<?php

use Tienda\Domain\Product;
use Tienda\Support\View;

/** @var list<Product> $products */
?>
<section class="hero">
    <h1>Productos destacados</h1>
    <p>Landing pública alimentada desde MySQL (`tienda1`). Solo se listan productos activos.</p>
</section>

<?php if ($products === []): ?>
    <div class="empty">Todavía no hay productos publicados.</div>
<?php else: ?>
    <section class="grid">
        <?php foreach ($products as $product): ?>
            <article class="card">
                <img
                    src="<?= View::e($product->imagenUrl ?: 'https://picsum.photos/seed/default/640/400') ?>"
                    alt="<?= View::e($product->nombre) ?>"
                >
                <div class="card-body">
                    <h2><?= View::e($product->nombre) ?></h2>
                    <p><?= View::e(mb_strimwidth($product->descripcion, 0, 110, '...')) ?></p>
                    <div class="price"><?= View::e($product->precioFormateado()) ?></div>
                    <small>Stock: <?= (int) $product->stock ?></small>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
