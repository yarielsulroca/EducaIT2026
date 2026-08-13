<?php

/**
 * Archivo: clase3/acciones-simples/sumar.php
 *
 * ¿De dónde se carga?
 * Lo trae el Front Controller con:
 *   require __DIR__ . "/acciones-simples/sumar.php";
 * cuando el alumno elige la opción 2.
 */

echo "=== Accion: Sumar ===" . PHP_EOL;

echo "Primer numero: ";
/**
 * $a y $b nacen ACÁ, desde la consola.
 * is_numeric() es una función de PHP (no nuestra).
 */
$a = trim(fgets(STDIN));

echo "Segundo numero: ";
$b = trim(fgets(STDIN));

if (!is_numeric($a) || !is_numeric($b)) {
    echo "Debes escribir numeros validos." . PHP_EOL;
} else {
    // $resultado nace ACÁ, sumando lo que escribió el alumno
    $resultado = $a + $b;
    echo "Resultado: {$a} + {$b} = {$resultado}" . PHP_EOL;
}
