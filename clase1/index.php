<?php

require_once __DIR__ . '/Humano.php';

// Crear instancias (objetos) de la clase Humano
$persona1 = new Humano('Ana', 25, 'femenino');
$persona2 = new Humano('Luis', 17, 'masculino');

echo $persona1->presentarse() . PHP_EOL;

echo $persona2->presentarse() . PHP_EOL;

echo PHP_EOL;

// Cumplir años
$persona2->cumplirAnios();
$persona2->cumplirAnios();

echo "Después de cumplir años: " . $persona2->presentarse() . PHP_EOL;

echo PHP_EOL;

// Verificar mayoría de edad
echo $persona1->getNombre() . ' es mayor de edad? '
    . ($persona1->esMayorDeEdad() ? 'Sí' : 'No') . PHP_EOL;

echo $persona2->getNombre() . ' es mayor de edad? '
    . ($persona2->esMayorDeEdad() ? 'Sí' : 'No') . PHP_EOL;
	
	
echo $persona2->getEdad(). PHP_EOL;
	
