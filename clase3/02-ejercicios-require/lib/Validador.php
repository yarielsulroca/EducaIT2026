<?php

/**
 * Archivo: clase3/02-ejercicios-require/lib/Validador.php
 *
 * ¿De dónde sale?
 * Se carga con:
 *   require_once __DIR__ . "/lib/Validador.php";
 *
 * Después se usan sus métodos así:
 *   Validador::email("ana@mail.com")
 *   Validador::noVacio("texto")
 *
 * El :: significa método estático:
 * se llama desde la clase, sin crear un objeto new Validador().
 */

class Validador
{
    /**
     * Método: email
     * Dónde se usa: 02-require_once.php y 05-mini-caso-front-controller.php
     *
     * ¿Qué hace?
     * Revisa si el texto tiene formato de email.
     *
     * @param string $email  Texto a validar
     * @return bool          true = válido / false = inválido
     *
     * Ejemplo:
     *   Validador::email("ana@mail.com");     // true
     *   Validador::email("ana-sin-arroba");   // false
     */
    public static function email(string $email): bool
    {
        // filter_var es una función de PHP para validar/filtrar datos
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Método: noVacio
     * Dónde se usa: ejercicios que validan texto (mini casos)
     *
     * ¿Qué hace?
     * Devuelve true si hay texto (después de sacar espacios).
     *
     * @param string $texto  Texto a revisar
     * @return bool
     *
     * Ejemplo:
     *   Validador::noVacio("Ana");  // true
     *   Validador::noVacio("   ");  // false
     */
    public static function noVacio(string $texto): bool
    {
        // trim() saca espacios al inicio y al final
        return trim($texto) !== '';
    }
}
