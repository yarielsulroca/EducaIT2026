<?php

/**
 * 6) INTERFACES (realización / implementación)
 *
 * Condiciones descriptivas:
 * - La interfaz define un CONTRATO: qué métodos debe tener una clase.
 * - No dice cómo se implementan (sin lógica, solo firmas).
 * - Una clase que implementa la interfaz DEBE definir todos esos métodos.
 * - Permite tratar objetos distintos de forma uniforme (polimorfismo).
 * - En PHP: interface X { ... } / class Y implements X
 *
 * Frase didáctica: "Auto e Bicicleta CUMPLEN el contrato Transportable".
 */

interface Transportable
{
    public function acelerar(): string;
    public function frenar(): string;
}

class Auto implements Transportable
{
    public function acelerar(): string
    {
        return "El auto acelera con el motor.";
    }

    public function frenar(): string
    {
        return "El auto frena con ABS.";
    }
}

class Bicicleta implements Transportable
{
    public function acelerar(): string
    {
        return "La bicicleta acelera pedaleando.";
    }

    public function frenar(): string
    {
        return "La bicicleta frena con las manijas.";
    }
}

// Polimorfismo: mismo contrato, distinta implementación
function probarTransporte(Transportable $t): void
{
    echo $t->acelerar() . PHP_EOL;
    echo $t->frenar() . PHP_EOL;
}

// --- Ejercicio / demo ---
probarTransporte(new Auto());
echo "-----" . PHP_EOL;
probarTransporte(new Bicicleta());
