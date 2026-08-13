<?php

/**
 * =========================================================
 * EJERCICIO 3 — Front Controller con HTML (navegador)
 * Carpeta: clase3/front-controller-html
 * =========================================================
 *
 * Este archivo es el FRONT CONTROLLER (el "portero").
 * TODAS las páginas pasan por acá.
 *
 * Cómo probarlo en Windows:
 * 1) Abrí PowerShell en la carpeta EducacionIT
 * 2) Ejecutá:
 *      php -S localhost:8000 -t clase3\front-controller-html
 * 3) Abrí el navegador en:
 *      http://localhost:8000
 *      http://localhost:8000/index.php?accion=inicio
 *      http://localhost:8000/index.php?accion=contacto
 *
 * Flujo:
 *   Navegador → index.php → elige acción → require del archivo → HTML
 */

declare(strict_types=1);

/**
 * $accion nace ACÁ.
 * Viene de la URL, por ejemplo:
 *   index.php?accion=contacto
 *
 * Si no viene nada, usamos "inicio" por defecto.
 * $_GET es de PHP: lee parámetros de la URL.
 */
$accion = $_GET['accion'] ?? 'inicio';

/**
 * Lista de acciones permitidas.
 * Cada acción apunta a un archivo de backend/vista.
 *
 * ¿De dónde salen esos archivos?
 * De la carpeta: front-controller-html\acciones\
 */
$rutas = [
    'inicio'   => __DIR__ . '/acciones/inicio.php',
    'contacto' => __DIR__ . '/acciones/contacto.php',
    'guardar'  => __DIR__ . '/acciones/guardar.php',
];

/**
 * Si la acción no existe en $rutas, mostramos error 404.
 * http_response_code() es de PHP: cambia el código HTTP.
 */
if (!isset($rutas[$accion])) {
    http_response_code(404);
    require __DIR__ . '/acciones/error.php';
    exit;
}

/**
 * Cargamos el archivo de la acción elegida.
 * require = obligatorio (si falta el archivo, se corta).
 *
 * Ejemplo:
 *   accion=contacto → carga acciones/contacto.php
 */
require $rutas[$accion];
