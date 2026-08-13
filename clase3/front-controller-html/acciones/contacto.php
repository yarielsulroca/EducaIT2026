<?php

/**
 * Archivo: acciones/contacto.php
 *
 * ¿De dónde se carga?
 * Desde index.php cuando:
 *   index.php?accion=contacto
 *
 * Muestra un formulario HTML.
 * El formulario envía los datos a:
 *   index.php?accion=guardar
 * con method="POST"
 */

$titulo = 'Contacto';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; }
        label { display: block; margin-top: 12px; }
        input, textarea { width: 100%; padding: 8px; }
        button { margin-top: 16px; padding: 8px 16px; }
        a { margin-right: 12px; }
    </style>
</head>
<body>
    <h1>Contacto</h1>

    <nav>
        <a href="index.php?accion=inicio">Inicio</a>
        <a href="index.php?accion=contacto">Contacto</a>
    </nav>

    <hr>

    <!--
        action = a dónde se envían los datos
        method="POST" = se envían ocultos en el cuerpo (no en la URL)
        name="nombre" / name="mensaje" = así los lee PHP en $_POST
    -->
    <form method="POST" action="index.php?accion=guardar">
        <label>
            Nombre:
            <input type="text" name="nombre" required>
        </label>

        <label>
            Mensaje:
            <textarea name="mensaje" rows="4" required></textarea>
        </label>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
