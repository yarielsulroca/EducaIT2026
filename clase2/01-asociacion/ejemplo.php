<?php

/**
 * 1) ASOCIACIÓN
 *
 * Condiciones descriptivas:
 * - Dos clases se relacionan porque "se conocen" o "se usan".
 * - Ninguna es dueña de la otra.
 * - Ambas pueden vivir por separado.
 * - Si borro un Alumno, el Curso sigue existiendo (y viceversa).
 * - Se representa guardando una referencia (atributo) al otro objeto.
 *
 * Frase didáctica: "Un Alumno CURSA un Curso" / "Un Curso TIENE alumnos asociados".
 */

class Curso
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

class Alumno
{
    private string $nombre;
    // Asociación: el alumno conoce/cursa un curso (referencia, no posesión fuerte)
    private ?Curso $curso = null;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function asociarCurso(Curso $curso): void
    {
        $this->curso = $curso;
    }

    public function describir(): string
    {
        if ($this->curso === null) {
            return "{$this->nombre} no está asociado a ningún curso.";
        }

        return "{$this->nombre} cursa: " . $this->curso->getNombre();
    }
}

// --- Ejercicio / demo ---
$cursoPhp = new Curso("PHP Orientado a Objetos");
$alumno = new Alumno("Lucía");

echo $alumno->describir() . PHP_EOL;

$alumno->asociarCurso($cursoPhp);
echo $alumno->describir() . PHP_EOL;

// El curso existe independiente del alumno
echo "Curso independiente: " . $cursoPhp->getNombre() . PHP_EOL;
