<?php

/**
 * L — Principio de Sustitución de Liskov (MAL)
 *
 * Regla: si B hereda de A, deberías poder usar B donde se espera A
 * sin que el programa falle ni cambie las reglas del juego.
 *
 * Frase didáctica: "Un ProductoDigital NO es un ProductoFisico disfrazado".
 *
 * Producto promete descontarStock().
 * ProductoDigital hereda, pero TIRA una excepción.
 * Cualquier código que reciba un Producto y llame descontarStock() se rompe
 * si le pasás un digital. Eso viola Liskov.
 */

class Producto
{
    protected string $nombre;
    protected int $stock;

    public function __construct(string $nombre, int $stock)
    {
        $this->nombre = $nombre;
        $this->stock = $stock;
    }

    public function getNombre(): string
    {
        return $this->nombre;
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

class ProductoDigital extends Producto
{
    public function __construct(string $nombre)
    {
        parent::__construct($nombre, 0);
    }

    // Viola Liskov: no cumple el contrato de la padre
    public function descontarStock(int $unidades): void
    {
        throw new RuntimeException("{$this->nombre} es digital: no tiene stock");
    }
}

function vender(Producto $producto): void
{
    echo "Vendiendo {$producto->getNombre()}..." . PHP_EOL;
    $producto->descontarStock(1);
}

echo "=== LSP MAL: la hija no puede sustituir a la padre ===" . PHP_EOL;

$remera = new Producto("Remera", 10);
vender($remera);

echo PHP_EOL;

$ebook = new ProductoDigital("eBook PHP");

try {
    vender($ebook); // mismo código, pero explota
} catch (RuntimeException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;
echo "vender() cree que TODO Producto tiene stock." . PHP_EOL;
echo "ProductoDigital miente: parece un Producto, pero no se comporta como uno." . PHP_EOL;
echo "Mirá el bien.php: se separan los contratos." . PHP_EOL;
