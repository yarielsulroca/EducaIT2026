<?php

/**
 * EJERCICIO 2 — require_once
 *
 * Igual que require, pero si el archivo ya se cargó,
 * NO lo vuelve a cargar.
 *
 * Ejecutar (Windows PowerShell), estando en esta carpeta:
 *   php 02-require_once.php
 */

echo "=== EJERCICIO require_once ===" . PHP_EOL;

/**
 * Cargamos la clase Validador desde lib/Validador.php
 * Gracias a esto podemos usar:
 *   Validador::email(...)
 */
require_once __DIR__ . "/lib/Validador.php";

/**
 * Segunda carga a propósito:
 * con require_once NO vuelve a declarar la clase
 * (evita el error "Cannot redeclare class Validador")
 */
require_once __DIR__ . "/lib/Validador.php";

// Validador::email() SALE de lib/Validador.php → método email()
echo "Email bueno: " . (Validador::email("ana@mail.com") ? "si" : "no") . PHP_EOL;
echo "Email malo: " . (Validador::email("ana-sin-arroba") ? "si" : "no") . PHP_EOL;
