<?php

require_once __DIR__ . '/Caja.php';
require_once __DIR__ . '/Producto.php';

// 1) Crear productos
$libro = new Producto("Libro de PHP", 0.5);
$notebook = new Producto("Notebook", 2.3);

// 2) Crear cajas
$caja1 = new Caja(30, 20, 10);
$caja2 = new Caja(50, 40, 15);

// 3) Relación: guardar un producto DENTRO de cada caja
$caja1->guardarProducto($libro);
$caja2->guardarProducto($notebook);

// 4) Ver el resultado de la composición
echo $caja1->describir() . PHP_EOL;
echo $caja2->describir() . PHP_EOL;

// 5) Acceder al producto a través de la caja
echo "Nombre del producto en caja1: " . $caja1->getProducto()->getNombre() . PHP_EOL;
?>
