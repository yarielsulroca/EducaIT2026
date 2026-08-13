<?php

/**
 * Archivo: acciones/error.php
 *
 * ¿De dónde se carga?
 * Desde index.php cuando la acción NO existe, por ejemplo:
 *   index.php?accion=noexiste
 */

$titulo = 'No encontrado';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; }
    </style>
</head>
<body>
    <h1>404 - Acción no encontrada</h1>
    <p>Esa acción no está registrada en el Front Controller.</p>
    <p><a href="index.php?accion=inicio">Volver al inicio</a></p>
</body>
</html>
