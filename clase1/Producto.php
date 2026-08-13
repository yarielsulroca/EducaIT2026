<?php

/**
 * Clase Producto
 * Relación didáctica con Caja: COMPOSICIÓN
 * "Una Caja TIENE UN Producto" (Caja contiene a Producto)
 */
class Producto
{
    private string $nombre;
    private float $peso;

    public function __construct(string $nombre, float $peso)
    {
        $this->nombre = $nombre;
        $this->peso = $peso;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPeso(): float
    {
        return $this->peso;
    }

    public function describir(): string
    {
        return "Producto: {$this->nombre} ({$this->peso} kg)";
    }
}
