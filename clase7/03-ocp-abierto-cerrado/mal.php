<?php

/**
 * O — Principio Abierto/Cerrado (MAL)
 *
 * Regla: abierto para EXTENDER, cerrado para MODIFICAR.
 * Tenés que poder agregar un caso nuevo sin reescribir lo que ya funciona.
 *
 * Frase didáctica: "Cada medio de pago nuevo no debería obligarte a abrir el if".
 *
 * Acá CalculadoraPago tiene un if/elseif por cada medio.
 * Para agregar MercadoPago HAY QUE EDITAR esta clase.
 * Eso rompe el principio: no está cerrada a modificación.
 */

class CalculadoraPago
{
    public function cobrar(float $total, string $medio): float
    {
        if ($medio === 'efectivo') {
            return $total * 0.90; // 10% de descuento
        }

        if ($medio === 'tarjeta') {
            return $total * 1.10; // 10% de recargo
        }

        if ($medio === 'transferencia') {
            return $total; // precio de lista
        }

        throw new InvalidArgumentException("Medio de pago desconocido: {$medio}");
    }
}

echo "=== OCP MAL: hay que modificar la clase para cada medio nuevo ===" . PHP_EOL;

$caja = new CalculadoraPago();
echo "Efectivo \$1000 → \$" . $caja->cobrar(1000, 'efectivo') . PHP_EOL;
echo "Tarjeta  \$1000 → \$" . $caja->cobrar(1000, 'tarjeta') . PHP_EOL;
echo "Transfer \$1000 → \$" . $caja->cobrar(1000, 'transferencia') . PHP_EOL;

echo PHP_EOL;
echo "Para agregar MercadoPago tendrías que ENTRAR a CalculadoraPago" . PHP_EOL;
echo "y sumar otro if. Cada if nuevo es un riesgo de romper los anteriores." . PHP_EOL;
echo "Mirá el bien.php: se agrega una clase nueva, sin tocar las viejas." . PHP_EOL;
