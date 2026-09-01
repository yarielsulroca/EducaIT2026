<?php

/**
 * O — Principio Abierto/Cerrado (BIEN)
 *
 * Se logra con una abstracción (interfaz) y clases nuevas que la implementan.
 * Caja cobra usando CUALQUIER MedioPago. No conoce los detalles de cada uno.
 *
 * Frase didáctica: "Para un medio nuevo, creás una clase nueva. Caja no se toca".
 *
 * Abierto a extensión  → MercadoPago es una clase extra.
 * Cerrado a modificación → CalculadoraPago / Caja no cambian.
 */

interface MedioPago
{
    public function nombre(): string;

    public function cobrar(float $total): float;
}

class Efectivo implements MedioPago
{
    public function nombre(): string
    {
        return 'Efectivo';
    }

    public function cobrar(float $total): float
    {
        return $total * 0.90;
    }
}

class Tarjeta implements MedioPago
{
    public function nombre(): string
    {
        return 'Tarjeta';
    }

    public function cobrar(float $total): float
    {
        return $total * 1.10;
    }
}

class Transferencia implements MedioPago
{
    public function nombre(): string
    {
        return 'Transferencia';
    }

    public function cobrar(float $total): float
    {
        return $total;
    }
}

// EXTENSIÓN: medio nuevo. No se editó ninguna clase anterior.
class MercadoPago implements MedioPago
{
    public function nombre(): string
    {
        return 'MercadoPago';
    }

    public function cobrar(float $total): float
    {
        return $total * 1.05; // 5% de recargo
    }
}

class Caja
{
    public function cobrar(float $total, MedioPago $medio): float
    {
        return $medio->cobrar($total);
    }
}

echo "=== OCP BIEN: se extiende con clases nuevas, sin tocar Caja ===" . PHP_EOL;

$caja = new Caja();
$medios = [
    new Efectivo(),
    new Tarjeta(),
    new Transferencia(),
    new MercadoPago(), // agregado sin modificar Caja ni los otros medios
];

foreach ($medios as $medio) {
    $final = $caja->cobrar(1000, $medio);
    echo "{$medio->nombre()} \$1000 → \${$final}" . PHP_EOL;
}

echo PHP_EOL;
echo "Caja solo conoce la interfaz MedioPago." . PHP_EOL;
echo "Mañana CriptoPago implementa MedioPago y entra a la lista. Caja sigue igual." . PHP_EOL;
