<?php

/**
 * 5) DEPENDENCIA
 *
 * Condiciones descriptivas:
 * - Relación más débil: "usa temporalmente".
 * - Una clase necesita otra solo dentro de un método.
 * - NO se guarda como atributo de la clase.
 * - Aparece como parámetro, variable local o retorno puntual.
 * - Si cambia la clase usada, puede romper a quien depende de ella.
 *
 * Frase didáctica: "Pedido DEPENDE de CalculadoraParaEnvio (solo al calcular)".
 *
 * Diferencia con asociación:
 * - Asociación: mantiene referencia (atributo).
 * - Dependencia: la usa un momento y listo.
 */

class CalculadoraEnvio
{
    public function calcular(float $pesoKg, float $precioPorKg): float
    {
        return $pesoKg * $precioPorKg;
    }
}

class Pedido
{
    private string $codigo;
    private float $pesoKg;

    public function __construct(string $codigo, float $pesoKg)
    {
        $this->codigo = $codigo;
        $this->pesoKg = $pesoKg;
    }

    // Dependencia: recibe CalculadoraEnvio solo aquí (no es atributo)
    public function costoEnvio(CalculadoraEnvio $calculadora, float $precioPorKg): float
    {
        return $calculadora->calcular($this->pesoKg, $precioPorKg);
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }
}

// --- Ejercicio / demo ---
$pedido = new Pedido("PED-001", 2.5);
$calculadora = new CalculadoraEnvio();

$costo = $pedido->costoEnvio($calculadora, 150.0);
echo "Pedido {$pedido->getCodigo()} - costo de envío: $costo" . PHP_EOL;
