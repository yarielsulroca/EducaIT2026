<?php

use Tienda\Support\Csrf;
use Tienda\Support\View;
?>
<div class="login-wrap">
    <div class="login-card">
        <h1>Ingreso Admin</h1>
        <p style="color:#5b677a;">Usá las credenciales del archivo <code>.env</code></p>

        <form class="form-grid" method="post" action="/admin/login">
            <?= Csrf::field() ?>

            <label>
                Usuario
                <input type="text" name="usuario" required autocomplete="username">
            </label>

            <label>
                Contraseña
                <input type="password" name="password" required autocomplete="current-password">
            </label>

            <button class="btn" type="submit">Entrar</button>
        </form>
    </div>
</div>
