<?php

/**
 * 2) AGREGACIÓN
 *
 * Condiciones descriptivas:
 * - Relación TODO-PARTE débil: "tiene un / tiene varios".
 * - El TODO (Equipo) agrupa PARTES (Jugadores).
 * - Las partes se crean AFUERA y se agregan después.
 * - Si se destruye el Equipo, los Jugadores pueden seguir existiendo.
 * - El todo NO es dueño absoluto de las partes.
 *
 * Frase didáctica: "Un Equipo AGREGA Jugadores" (los jugadores existen solos).
 */

class Jugador
{
    private string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}

class Equipo
{
    private string $nombre;
    /** @var Jugador[] */
    private array $jugadores = [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    // Agregación: recibimos un jugador ya existente
    public function agregarJugador(Jugador $jugador): void
    {
        $this->jugadores[] = $jugador;
    }

    public function listar(): string
    {
        if (count($this->jugadores) === 0) {
            return "Equipo {$this->nombre}: sin jugadores.";
        }

        $nombres = array_map(fn(Jugador $j) => $j->getNombre(), $this->jugadores);
        return "Equipo {$this->nombre}: " . implode(", ", $nombres);
    }
}

// --- Ejercicio / demo ---
// Los jugadores nacen FUERA del equipo (clave de la agregación)
$j1 = new Jugador("Ana");
$j2 = new Jugador("Bruno");

$equipo = new Equipo("EducacionIT FC");
$equipo->agregarJugador($j1);
$equipo->agregarJugador($j2);

echo $equipo->listar() . PHP_EOL;

// Si "destruimos" el equipo, los jugadores siguen existiendo
unset($equipo);
echo "Jugadores siguen vivos: {$j1->getNombre()}, {$j2->getNombre()}" . PHP_EOL;
