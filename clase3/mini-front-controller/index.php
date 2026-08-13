<?php

/**
 * Mini Front Controller simple (consola)
 *
 * Este archivo es el "portero":
 * pregunta la opción y carga el archivo correcto con require.
 *
 * Ejecutar en Windows (PowerShell):
 *
 * Desde EducacionIT:
 *   php clase3\mini-front-controller\index.php
 *
 * Desde clase3:
 *   php mini-front-controller\index.php
 *
 * Desde esta carpeta (mini-front-controller):
 *   php index.php
 */

echo "Mini Front Controller" . PHP_EOL;
echo "1) Inicio" . PHP_EOL;
echo "2) Contacto" . PHP_EOL;
echo "Elegi 1 o 2: ";

/**
 * $opcion nace ACÁ (teclado / PowerShell).
 */
$opcion = trim(fgets(STDIN));
echo PHP_EOL;

/**
 * Según la opción, cargamos otro archivo.
 * La salida que ves SALE del archivo requerido.
 */
if ($opcion === "1") {
    // Contenido SALE de acciones/inicio.php
    require __DIR__ . "/acciones/inicio.php";
} elseif ($opcion === "2") {
    // Contenido SALE de acciones/contacto.php
    require __DIR__ . "/acciones/contacto.php";
} else {
    echo "Opcion no valida." . PHP_EOL;
}
