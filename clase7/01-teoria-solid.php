<?php

/**
 * CLASE 7 — SOLID
 *
 * SOLID son 5 principios para diseñar clases que se puedan
 * entender, cambiar y ampliar sin romper lo que ya funciona.
 *
 * S — Single Responsibility      → una clase, una razón para cambiar
 * O — Open/Closed                → abrir para extender, cerrar para modificar
 * L — Liskov Substitution        → la hija puede reemplazar a la padre
 * I — Interface Segregation      → interfaces chicas y específicas
 * D — Dependency Inversion       → depender de abstracciones, no de detalles
 *
 * En cada carpeta hay DOS archivos:
 *   mal.php  → lo que NO conviene hacer (y por qué)
 *   bien.php → la versión que respeta el principio
 *
 * Cómo ejecutar (PowerShell), desde EducacionIT:
 *
 *   php clase7\01-teoria-solid.php
 *   php clase7\02-srp-responsabilidad-unica\mal.php
 *   php clase7\02-srp-responsabilidad-unica\bien.php
 *   php clase7\03-ocp-abierto-cerrado\mal.php
 *   php clase7\03-ocp-abierto-cerrado\bien.php
 *   php clase7\04-lsp-sustitucion-liskov\mal.php
 *   php clase7\04-lsp-sustitucion-liskov\bien.php
 *   php clase7\05-isp-segregacion-interfaces\mal.php
 *   php clase7\05-isp-segregacion-interfaces\bien.php
 *   php clase7\06-dip-inversion-dependencias\mal.php
 *   php clase7\06-dip-inversion-dependencias\bien.php
 *
 * Si YA estás dentro de clase7:
 *   php 01-teoria-solid.php
 *   php 02-srp-responsabilidad-unica\mal.php
 */

echo "========================================" . PHP_EOL;
echo "  SOLID — mapa de la clase 7" . PHP_EOL;
echo "========================================" . PHP_EOL;
echo PHP_EOL;

$principios = [
    'S' => [
        'nombre' => 'Responsabilidad Única',
        'carpeta' => '02-srp-responsabilidad-unica',
        'idea' => 'Una clase debe tener UNA sola razón para cambiar.',
        'pregunta' => 'Si cambio el mail, ¿tengo que tocar la clase Pedido?',
    ],
    'O' => [
        'nombre' => 'Abierto / Cerrado',
        'carpeta' => '03-ocp-abierto-cerrado',
        'idea' => 'Agregar funciones nuevas sin editar el código que ya anda.',
        'pregunta' => '¿Puedo sumar MercadoPago sin reescribir el if de pagos?',
    ],
    'L' => [
        'nombre' => 'Sustitución de Liskov',
        'carpeta' => '04-lsp-sustitucion-liskov',
        'idea' => 'Donde usás la padre, la hija tiene que funcionar igual de bien.',
        'pregunta' => '¿Puedo pasar ProductoDigital donde espero un Producto?',
    ],
    'I' => [
        'nombre' => 'Segregación de Interfaces',
        'carpeta' => '05-isp-segregacion-interfaces',
        'idea' => 'Nadie debería implementar métodos que no usa.',
        'pregunta' => '¿Un pedido digital está obligado a empaquetar()?',
    ],
    'D' => [
        'nombre' => 'Inversión de Dependencias',
        'carpeta' => '06-dip-inversion-dependencias',
        'idea' => 'El negocio no depende de MySQL: ambos dependen de una interfaz.',
        'pregunta' => '¿Puedo cambiar el guardado a un archivo sin tocar PedidoServicio?',
    ],
];

foreach ($principios as $letra => $p) {
    echo "{$letra} — {$p['nombre']}" . PHP_EOL;
    echo "    {$p['idea']}" . PHP_EOL;
    echo "    Pregunta guía: {$p['pregunta']}" . PHP_EOL;
    echo "    Carpeta: {$p['carpeta']}" . PHP_EOL;
    echo PHP_EOL;
}

echo "Tip: corré primero el mal.php y después el bien.php de cada carpeta." . PHP_EOL;
echo "La diferencia se ve en la consola y en los comentarios del código." . PHP_EOL;
