<?php

/**
 * 6) ABSTRACCIÓN (abstract class)
 *
 * Condiciones descriptivas:
 * - Se define una clase abstracta que representa una idea general.
 * - No se puede crear un objeto directo de la clase abstracta.
 * - Puede tener métodos concretos (con lógica) y métodos abstractos (sin lógica).
 * - Las clases hijas DEBEN implementar los métodos abstractos.
 * - Sirve para obligar un comportamiento común y dejar el detalle a cada hija.
 * - En PHP: abstract class ... { abstract public function ...(); }
 *
 * Frase didáctica: "Figura es una idea abstracta; Círculo y Rectángulo la concretan".
 *
 * Diferencia con herencia simple:
 * - Herencia: la padre puede ser concreta e instanciable.
 * - Abstracción: la padre NO se instancia; fuerza a las hijas a completar el contrato.
 */

abstract class Figura
{
    protected string $color;

    public function __construct(string $color)
    {
        $this->color = $color;
    }

    // Método concreto: todas las figuras lo heredan igual
    public function getColor(): string
    {
        return $this->color;
    }

    // Métodos abstractos: cada figura concreta decide cómo calcularlos
    abstract public function area(): float;

    abstract public function describir(): string;
}

class Circulo extends Figura
{
    private float $radio;

    public function __construct(string $color, float $radio)
    {
        parent::__construct($color);
        $this->radio = $radio;
    }

    public function area(): float
    {
        return pi() * $this->radio * $this->radio;
    }

    public function describir(): string
    {
        return "Círculo {$this->getColor()} - área: " . round($this->area(), 2);
    }
}

class Rectangulo extends Figura
{
    private float $base;
    private float $altura;

    public function __construct(string $color, float $base, float $altura)
    {
        parent::__construct($color);
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area(): float
    {
        return $this->base * $this->altura;
    }

    public function describir(): string
    {
        return "Rectángulo {$this->getColor()} - área: " . round($this->area(), 2);
    }
}

// --- Ejercicio / demo ---
// $figura = new Figura("rojo"); // ERROR: no se puede instanciar una clase abstracta

$circulo = new Circulo("rojo", 3);
$rectangulo = new Rectangulo("azul", 4, 5);

echo $circulo->describir() . PHP_EOL;
echo $rectangulo->describir() . PHP_EOL;
