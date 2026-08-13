<?php

/**
 * EJERCICIO 4 — include_once
 *
 * Como include, pero carga el archivo una sola vez.
 *
 * Ejecutar (Windows PowerShell), estando en esta carpeta:
 *   php 04-include_once.php
 */

echo "=== EJERCICIO include_once ===" . PHP_EOL;

/**
 * Cargamos helpers.php (funciones saludarAlumno y sumar)
 */
include_once __DIR__ . "/lib/helpers.php";

/**
 * Segunda carga: include_once la ignora
 * (no vuelve a declarar las funciones)
 */
include_once __DIR__ . "/lib/helpers.php";

// saludarAlumno() SALE de lib/helpers.php
echo saludarAlumno("Marco") . PHP_EOL;
echo "Fin." . PHP_EOL;
