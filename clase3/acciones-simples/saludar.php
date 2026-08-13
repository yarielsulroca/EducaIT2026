<?php

/**
 * Archivo: clase3/acciones-simples/saludar.php
 *
 * ¿De dónde se carga?
 * Lo trae el Front Controller con:
 *   require __DIR__ . "/acciones-simples/saludar.php";
 * cuando el alumno elige la opción 1.
 *
 * Este archivo NO se ejecuta solo normalmente:
 * se ejecuta porque otro archivo lo incluye.
 */

echo "=== Accion: Saludar ===" . PHP_EOL;
echo "Como te llamas? ";

/**
 * $nombre nace ACÁ (lo escribe el alumno en consola).
 * No viene de una clase ni de helpers.php.
 */
$nombre = trim(fgets(STDIN));

if ($nombre === "") {
    echo "No escribiste un nombre." . PHP_EOL;
} else {
    // Usamos la variable $nombre que acabamos de leer
    echo "Hola, {$nombre}!" . PHP_EOL;
}
