<?php

require_once __DIR__ . '/Producto.php';

/**
 * Clase Caja
 * Relación: composición con Producto
 * La Caja "tiene" un Producto adentro
 */
class Caja
{
    public float $ancho;
    public float $alto;
    public float $profundidad;

    // Relación: Caja tiene un Producto (puede estar vacía al inicio)
    private ?Producto $producto = null;

    public function __construct(float $ancho, float $alto, float $profundidad)
    {
        $this->ancho = $ancho;
        $this->alto = $alto;
        $this->profundidad = $profundidad;
    }

    // Guarda un Producto dentro de la Caja
    public function guardarProducto(Producto $producto): void
    {
        $this->producto = $producto;
    }

    // Devuelve el Producto guardado (o null si está vacía)
    public function getProducto(): ?Producto
    {
        return $this->producto;
    }

    public function calcularVolumen(): float
    {
        return $this->ancho * $this->alto * $this->profundidad;
    }

    public function describir(): string
    {
        $info = "Caja de {$this->ancho} x {$this->alto} x {$this->profundidad} (volumen: {$this->calcularVolumen()})";

        if ($this->producto === null) {
            return $info . " | Vacía";
        }

        return $info . " | Contiene: " . $this->producto->describir();
    }
}
