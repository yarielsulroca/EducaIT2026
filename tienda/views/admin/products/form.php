<?php

use Tienda\Domain\Product;
use Tienda\Support\Csrf;
use Tienda\Support\View;

/** @var Product|null $product */
$isEdit = $product instanceof Product;
$action = $isEdit ? '/admin/products/update' : '/admin/products';
?>
<section class="panel">
    <h1><?= $isEdit ? 'Editar producto' : 'Nuevo producto' ?></h1>

    <form class="form-grid" method="post" action="<?= View::e($action) ?>">
        <?= Csrf::field() ?>

        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $product->id ?>">
        <?php endif; ?>

        <label>
            Nombre *
            <input type="text" name="nombre" maxlength="120" required
                   value="<?= View::e($product->nombre ?? '') ?>">
        </label>

        <label>
            Descripción
            <textarea name="descripcion" rows="4"><?= View::e($product->descripcion ?? '') ?></textarea>
        </label>

        <label>
            Precio *
            <input type="number" name="precio" step="0.01" min="0" required
                   value="<?= View::e(isset($product) ? (string) $product->precio : '0') ?>">
        </label>

        <label>
            Stock *
            <input type="number" name="stock" min="0" required
                   value="<?= View::e(isset($product) ? (string) $product->stock : '0') ?>">
        </label>

        <label>
            URL de imagen
            <input type="text" name="imagen_url"
                   value="<?= View::e($product->imagenUrl ?? '') ?>"
                   placeholder="https://...">
        </label>

        <label>
            <span>
                <input type="checkbox" name="activo" value="1"
                    <?= !isset($product) || $product->activo ? 'checked' : '' ?>>
                Visible en la landing pública
            </span>
        </label>

        <div class="actions">
            <button class="btn" type="submit"><?= $isEdit ? 'Guardar cambios' : 'Crear producto' ?></button>
            <a class="btn btn-secondary" href="/admin/products">Cancelar</a>
        </div>
    </form>
</section>
