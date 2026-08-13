<?php

/**
 * EJERCICIO 5 — Front Controller muy simple + require
 *
 * Idea:
 * Este archivo pregunta una opción y, según la respuesta,
 * carga (require_once) el archivo que necesita.
 *
 * Ejecutar (Windows PowerShell), estando en esta carpeta:
 *   php 05-mini-caso-front-controller.php
 */

echo "=== Mini caso ===" . PHP_EOL;
echo "1) Ver mensaje OK" . PHP_EOL;
echo "2) Validar un email" . PHP_EOL;
echo "Elegi 1 o 2: ";

/**
 * fgets(STDIN) = lee lo que el alumno escribe en la consola
 * trim() = saca espacios y el Enter del final
 * Esta variable $opcion nace ACÁ, no viene de otro archivo.
 */
$opcion = trim(fgets(STDIN));
echo PHP_EOL;

if ($opcion === "1") {
    /**
     * Cargamos Mensaje.php para usar Mensaje::ok()
     * El método ok() SALE de lib/Mensaje.php
     */
    require_once __DIR__ . "/lib/Mensaje.php";
    echo Mensaje::ok("Todo bien") . PHP_EOL;

} elseif ($opcion === "2") {
    /**
     * Cargamos Validador.php y Mensaje.php
     * - Validador::email() SALE de lib/Validador.php
     * - Mensaje::ok() / Mensaje::error() SALEN de lib/Mensaje.php
     */
    require_once __DIR__ . "/lib/Validador.php";
    require_once __DIR__ . "/lib/Mensaje.php";

    echo "Escribí un email: ";
    // $email también nace acá, desde lo que escribe el alumno
    $email = trim(fgets(STDIN));

    if (Validador::email($email)) {
        echo Mensaje::ok("Email valido") . PHP_EOL;
    } else {
        echo Mensaje::error("Email invalido") . PHP_EOL;
    }

} else {
    echo "Opcion no valida." . PHP_EOL;
}
