<?php

/**
 * EJERCICIO 1 — require
 *
 * require = el archivo ES OBLIGATORIO.
 * Si no existe, el programa se corta con error.
 *
 * Ejecutar (Windows PowerShell), estando en esta carpeta:
 *   php 01-require.php
 */

echo "=== EJERCICIO require ===" . PHP_EOL;

/**
 * Acá "traemos" el archivo helpers.php
 * __DIR__ = carpeta actual de ESTE archivo
 * Entonces carga: ...\02-ejercicios-require\lib\helpers.php
 *
 * Gracias a este require, existen:
 *   - function saludarAlumno(...)
 *   - function sumar(...)
 */
require __DIR__ . "/lib/helpers.php";

// saludarAlumno() SALE de lib/helpers.php (la acabamos de cargar)
echo saludarAlumno("Lucia") . PHP_EOL;

// sumar() TAMBIÉN SALE de lib/helpers.php
echo "2 + 3 = " . sumar(2, 3) . PHP_EOL;
