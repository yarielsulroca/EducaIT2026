<?php

/**
 * Archivo: acciones/guardar.php
 *
 * ¿De dónde se carga?
 * Desde index.php cuando el formulario hace POST a:
 *   index.php?accion=guardar
 *
 * Acá está el BACKEND simple:
 * 1) leer datos del formulario ($_POST)
 * 2) validar
 * 3) mostrar resultado en HTML
 *
 * $_POST es de PHP: trae los campos del form con method="POST"
 */

/**
 * Estas variables nacen ACÁ, desde el formulario.
 * name="nombre"  → $_POST['nombre']
 * name="mensaje" → $_POST['mensaje']
 */
$nombre  = trim((string)($_POST['nombre'] ?? ''));
$mensaje = trim((string)($_POST['mensaje'] ?? ''));

/**
 * Validación básica del lado servidor.
 * Nunca confiar solo en "required" del HTML.
 */
$ok = ($nombre !== '' && $mensaje !== '');

$titulo = $ok ? 'Enviado' : 'Error';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; }
        .ok { color: green; }
        .error { color: crimson; }
        a { margin-right: 12px; }
    </style>
</head>
<body>
    <h1>Resultado</h1>

    <nav>
        <a href="index.php?accion=inicio">Inicio</a>
        <a href="index.php?accion=contacto">Contacto</a>
    </nav>

    <hr>

    <?php if ($ok): ?>
        <p class="ok"><strong>OK:</strong> datos recibidos por el Front Controller.</p>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Mensaje:</strong> <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?></p>
        <!--
            htmlspecialchars() es de PHP.
            Sirve para mostrar texto seguro en HTML
            (evita que alguien inyecte código).
        -->
    <?php else: ?>
        <p class="error"><strong>ERROR:</strong> completá nombre y mensaje.</p>
        <p><a href="index.php?accion=contacto">Volver al formulario</a></p>
    <?php endif; ?>
</body>
</html>
