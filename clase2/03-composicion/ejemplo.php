<?php

/**
 * 3) COMPOSICIÓN
 *
 * Condiciones descriptivas:
 * - Relación TODO-PARTE fuerte: el TODO es DUEÑO de las PARTES.
 * - Las partes se crean DENTRO del todo (o no tienen sentido sin él).
 * - Ciclo de vida ligado: si muere el todo, mueren las partes.
 * - Más fuerte que la agregación.
 *
 * Frase didáctica: "Una Casa ESTÁ COMPUESTA de Habitaciones".
 *
 * Diferencia con agregación:
 * - Agregación: partes creadas afuera → se agregan.
 * - Composición: partes creadas adentro → pertenecen.
 */

class Habitacion
{
    private string $nombre;
    private float $metrosCuadrados;

    public function __construct(string $nombre, float $metrosCuadrados)
    {
        $this->nombre = $nombre;
        $this->metrosCuadrados = $metrosCuadrados;
    }

    public function describir(): string
    {
        return "{$this->nombre} ({$this->metrosCuadrados} m2)";
    }
}

class Casa
{
    private string $direccion;
    /** @var Habitacion[] */
    private array $habitaciones = [];

    public function __construct(string $direccion)
    {
        $this->direccion = $direccion;

        // Composición: las habitaciones nacen CON la casa
        $this->habitaciones[] = new Habitacion("Living", 20.5);
        $this->habitaciones[] = new Habitacion("Cocina", 12.0);
        $this->habitaciones[] = new Habitacion("Dormitorio", 15.0);
    }

    public function describir(): string
    {
        $lista = array_map(fn(Habitacion $h) => $h->describir(), $this->habitaciones);
        return "Casa en {$this->direccion}: " . implode(" | ", $lista);
    }
}

// --- Ejercicio / demo ---
$casa = new Casa("Av. Siempre Viva 742");
echo $casa->describir() . PHP_EOL;

// Al destruir la casa, se pierden también sus habitaciones (composición)
unset($casa);
echo "Al destruir la Casa, sus Habitaciones dejan de estar accesibles." . PHP_EOL;
