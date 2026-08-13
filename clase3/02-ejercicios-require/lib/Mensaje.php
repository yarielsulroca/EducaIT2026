<?php

/**
 * Archivo: clase3/02-ejercicios-require/lib/Mensaje.php
 *
 * ¿De dónde sale?
 * Se carga con:
 *   require_once __DIR__ . "/lib/Mensaje.php";
 *   o include __DIR__ . "/lib/Mensaje.php";
 *
 * Después se usan sus métodos así:
 *   Mensaje::ok("Todo bien")
 *   Mensaje::error("Fallo algo")
 */

class Mensaje
{
    /**
     * Método: ok
     * Dónde se usa: 03-include.php y 05-mini-caso-front-controller.php
     *
     * ¿Qué hace?
     * Arma un texto de éxito con prefijo [OK].
     *
     * @param string $texto  Mensaje a mostrar
     * @return string
     *
     * Ejemplo:
     *   echo Mensaje::ok("Include funciono");
     *   // imprime: [OK] Include funciono
     */
    public static function ok(string $texto): string
    {
        return "[OK] {$texto}";
    }

    /**
     * Método: error
     * Dónde se usa: 05-mini-caso-front-controller.php
     *
     * ¿Qué hace?
     * Arma un texto de error con prefijo [ERROR].
     *
     * @param string $texto  Mensaje a mostrar
     * @return string
     *
     * Ejemplo:
     *   echo Mensaje::error("Email invalido");
     *   // imprime: [ERROR] Email invalido
     */
    public static function error(string $texto): string
    {
        return "[ERROR] {$texto}";
    }
}
