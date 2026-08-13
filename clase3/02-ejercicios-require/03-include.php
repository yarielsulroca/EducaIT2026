<?php

/**
 * EJERCICIO 3 — include
 *
 * include = intenta cargar el archivo.
 * Si falta, avisa (warning) pero el programa SIGUE.
 *
 * Ejecutar (Windows PowerShell), estando en esta carpeta:
 *   php 03-include.php
 */

echo "=== EJERCICIO include ===" . PHP_EOL;

/**
 * Cargamos la clase Mensaje desde lib/Mensaje.php
 * Gracias a esto podemos usar:
 *   Mensaje::ok(...)
 *   Mensaje::error(...)
 */
include __DIR__ . "/lib/Mensaje.php";

// Mensaje::ok() SALE de lib/Mensaje.php → método ok()
echo Mensaje::ok("Include funciono") . PHP_EOL;

/**
 * Este archivo NO existe a propósito.
 * include avisa, pero no corta el programa.
 */
include __DIR__ . "/lib/banner-opcional.php";

echo "El programa continuo igual." . PHP_EOL;
