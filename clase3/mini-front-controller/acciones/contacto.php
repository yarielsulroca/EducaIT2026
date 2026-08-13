<?php

/**
 * Archivo: mini-front-controller/acciones/contacto.php
 *
 * ¿De dónde se carga?
 * Desde index.php, cuando el alumno elige opción 2:
 *   require __DIR__ . "/acciones/contacto.php";
 *
 * Las variables $nombre y $mensaje nacen ACÁ,
 * leyendo lo que escribe el alumno en consola.
 */

echo "Estás en CONTACTO." . PHP_EOL;

echo "Nombre: ";
$nombre = trim(fgets(STDIN)); // nace acá, desde teclado

echo "Mensaje: ";
$mensaje = trim(fgets(STDIN)); // nace acá, desde teclado

if ($nombre === "" || $mensaje === "") {
    echo "Faltan datos." . PHP_EOL;
} else {
    echo "Gracias, {$nombre}. Recibimos tu mensaje: {$mensaje}" . PHP_EOL;
}
