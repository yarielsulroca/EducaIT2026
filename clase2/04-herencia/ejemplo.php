<?php

/**
 * 4) HERENCIA (extends)
 *
 * Condiciones descriptivas:
 * - Relación "ES UN" (is-a).
 * - La clase hija hereda atributos y métodos de la padre.
 * - La hija puede agregar o sobrescribir comportamiento.
 * - Debe cumplirse: un Perro ES UN Animal (sustitución válida).
 * - En PHP: class Hija extends Padre
 *
 * Frase didáctica: "Perro hereda de Animal".
 */

class Animal
{
    protected string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function comer(): string
    {
        return "{$this->nombre} está comiendo.";
    }

    public function emitirSonido(): string
    {
        return "{$this->nombre} emite un sonido.";
    }
}

class Perro extends Animal
{
    // Especialización: redefine el método heredado
    public function emitirSonido(): string
    {
        return "{$this->nombre} dice: Guau!";
    }

    // Comportamiento propio de Perro
    public function moverCola(): string
    {
        return "{$this->nombre} mueve la cola.";
    }
}

class Gato extends Animal
{
    public function emitirSonido(): string
    {
        return "{$this->nombre} dice: Miau!";
    }
}

// --- Ejercicio / demo ---
$perro = new Perro("Firulais");
$gato = new Gato("Michi");

echo $perro->comer() . PHP_EOL;          // heredado
echo $perro->emitirSonido() . PHP_EOL;   // sobrescrito
echo $perro->moverCola() . PHP_EOL;      // propio

echo $gato->comer() . PHP_EOL;
echo $gato->emitirSonido() . PHP_EOL;
