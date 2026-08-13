<?php

/**
 * CLASE 3 — Front Controller (versión simple, consola)
 *
 * Idea en una frase:
 * Un solo archivo recibe el pedido y decide qué hacer.
 *
 * Cómo ejecutarlo en Windows (PowerShell):
 *
 * Si estás en EducacionIT:
 *   php clase3\01-teoria-front-controller.php
 *
 * Si YA estás dentro de clase3:
 *   php 01-teoria-front-controller.php
 *
 * Después el programa te pregunta qué querés hacer.
 */

echo "==============================" . PHP_EOL;
echo "  FRONT CONTROLLER (simple)" . PHP_EOL;
echo "==============================" . PHP_EOL;
echo PHP_EOL;
echo "Elegí una opción:" . PHP_EOL;
echo "1) Saludar" . PHP_EOL;
echo "2) Sumar dos numeros" . PHP_EOL;
echo "3) Salir" . PHP_EOL;
echo PHP_EOL;
echo "Escribí 1, 2 o 3 y presioná Enter: ";

/**
 * $opcion nace ACÁ.
 * fgets(STDIN) lee lo que el alumno escribe en PowerShell.
 * trim() limpia espacios y el Enter.
 */
$opcion = trim(fgets(STDIN));

echo PHP_EOL;

/**
 * El Front Controller decide qué archivo cargar.
 * require "trae" el código de otro archivo a este punto.
 *
 * __DIR__ = carpeta de ESTE archivo (clase3)
 * Entonces:
 *   opción 1 → clase3\acciones-simples\saludar.php
 *   opción 2 → clase3\acciones-simples\sumar.php
 */
if ($opcion === "1") {
    // La lógica de saludar SALE de acciones-simples/saludar.php
    require __DIR__ . "/acciones-simples/saludar.php";
} elseif ($opcion === "2") {
    // La lógica de sumar SALE de acciones-simples/sumar.php
    require __DIR__ . "/acciones-simples/sumar.php";
} elseif ($opcion === "3") {
    echo "Chau!" . PHP_EOL;
} else {
    echo "Opcion no valida." . PHP_EOL;
}

/**
 * TEORÍA BREVE (para explicar en clase)
 * ------------------------------------
 * 1) El alumno ejecuta UN solo archivo.
 * 2) Ese archivo pregunta qué quiere hacer.
 * 3) Según la respuesta, carga OTRO archivo con require.
 * 4) Ese otro archivo hace el trabajo.
 *
 * Eso es un Front Controller simple:
 *   "un portero que deriva a la acción correcta".
 *
 * Más adelante (parte visual) veremos lo mismo con HTML.
 */
