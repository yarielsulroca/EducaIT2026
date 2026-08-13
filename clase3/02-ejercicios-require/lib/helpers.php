<?php

/**
 * Archivo: clase3/02-ejercicios-require/lib/helpers.php
 *
 * ¿De dónde sale este archivo?
 * Lo cargan los ejercicios con require / include, por ejemplo:
 *   require __DIR__ . "/lib/helpers.php";
 *
 * Cuando se carga, quedan disponibles las funciones de abajo
 * para usarlas en el ejercicio.
 */

/**
 * Función: saludarAlumno
 * Dónde se usa: 01-require.php y 04-include_once.php
 *
 * @param string $nombre  Nombre que le pasamos al llamar la función
 * @return string         Texto de saludo listo para mostrar con echo
 *
 * Ejemplo de uso (en el ejercicio):
 *   echo saludarAlumno("Lucia");
 */
function saludarAlumno(string $nombre): string
{
    // {$nombre} inserta el valor recibido dentro del texto
    return "Hola, {$nombre}. Estás practicando includes en PHP.";
}

/**
 * Función: sumar
 * Dónde se usa: 01-require.php
 *
 * @param float $a  Primer número
 * @param float $b  Segundo número
 * @return float    Resultado de a + b
 *
 * Ejemplo de uso (en el ejercicio):
 *   echo sumar(2, 3);  // muestra 5
 */
function sumar(float $a, float $b): float
{
    return $a + $b;
}
