<?php

class Humano
{
    // Atributos  Pri
    private string $nombre;
    private int $edad;
    private string $genero;

    // Constructor
    public function __construct(string $nombre, int $edad, string $genero)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->genero = $genero;
    }

    // Getters
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function getGenero(): string
    {
        return $this->genero;
    }

    // Setters
    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setEdad(int $edad): void
    {
        if ($edad < 0) {
            throw new InvalidArgumentException('La edad no puede ser negativa.');
        }
        $this->edad = $edad;
    }

    public function setGenero(string $genero): void
    {
        $this->genero = $genero;
    }

    // Métodos de comportamiento
    public function presentarse(): string
    {
        return "Hola, me llamo {$this->nombre}, tengo {$this->edad} años y mi género es {$this->genero}.";
    }

    public function cumplirAnios()
    {
        $this->edad++;
    }

    public function esMayorDeEdad(): bool
    {
        return $this->edad >= 18;
    }
}
