<?php

/**
 * L — Principio de Sustitución de Liskov (BIEN)
 *
 * No se fuerza una herencia falsa.
 * Lo que TODOS los productos tienen (nombre, precio) va en Vendible.
 * Lo que SOLO los físicos tienen (stock) va en ConStock.
 *
 * Frase didáctica: "Donde pido ConStock, solo entra quien realmente tiene stock".
 *
 * ProductoDigital puede usarse donde se espera Vendible.
 * NUNCA se usa donde se espera ConStock. No hay sorpresas.
 */

interface Vendible
{
    public function getNombre(): string;

    public function getPrecio(): float;
}

interface ConStock
{
    public function descontarStock(int $unidades): void;

    public function getStock(): int;
}

class ProductoFisico implements Vendible, ConStock
{
    private string $nombre;
    private float $precio;
    private int $stock;

    public function __construct(string $nombre, float $precio, int $stock)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function descontarStock(int $unidades): void
    {
        if ($unidades > $this->stock) {
            throw new RuntimeException("No hay stock de {$this->nombre}");
        }

        $this->stock -= $unidades;
        echo "Stock de {$this->nombre}: {$this->stock}" . PHP_EOL;
    }
}

class ProductoDigital implements Vendible
{
    private string $nombre;
    private float $precio;

    public function __construct(string $nombre, float $precio)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function descargar(): void
    {
        echo "Descargando {$this->nombre}..." . PHP_EOL;
    }
}

function mostrarPrecio(Vendible $producto): void
{
    echo "{$producto->getNombre()} cuesta \${$producto->getPrecio()}" . PHP_EOL;
}

function venderFisico(ConStock $producto): void
{
    $producto->descontarStock(1);
}

echo "=== LSP BIEN: cada tipo cumple el contrato que promete ===" . PHP_EOL;

$remera = new ProductoFisico("Remera", 8000, 10);
$ebook = new ProductoDigital("eBook PHP", 2500);

mostrarPrecio($remera); // ok: es Vendible
mostrarPrecio($ebook);  // ok: también es Vendible

echo PHP_EOL;

venderFisico($remera);  // ok: es ConStock
$ebook->descargar();    // comportamiento propio, sin fingir stock

// venderFisico($ebook); // ERROR de tipos: eBook NO es ConStock.
// El compilador / el IDE te avisan ANTES de que explote en runtime.

echo PHP_EOL;
echo "mostrarPrecio() acepta cualquier Vendible: físico o digital. Sustitución válida." . PHP_EOL;
echo "venderFisico() solo acepta ConStock. El digital ni siquiera entra." . PHP_EOL;
