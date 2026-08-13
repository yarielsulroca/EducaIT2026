<?php

/**
 * Archivo: acciones/inicio.php
 *
 * ¿De dónde se carga?
 * Desde index.php cuando:
 *   index.php?accion=inicio
 * o simplemente:
 *   http://localhost:8000/
 *
 * Este archivo mezcla un poco de PHP + HTML.
 * Es la VISTA de inicio.
 */

// $titulo nace ACÁ. Lo usamos dentro del HTML de abajo.
$titulo = 'Inicio';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $titulo; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; }
        a { margin-right: 12px; }
    </style>
</head>
<body>
    <h1>Front Controller HTML</h1>
    <p>Todas las peticiones entran por <strong>index.php</strong>.</p>

    <nav>
        <!--
            Estos links vuelven al Front Controller.
            Cambian solo el parámetro ?accion=...
        -->
        <a href="index.php?accion=inicio">Inicio</a>
        <a href="index.php?accion=contacto">Contacto</a>
    </nav>

    <hr>
    <p>Estás en la acción: <strong>inicio</strong></p>
</body>
</html>
