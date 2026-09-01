<?php

/**
 * D — Inversión de Dependencias (MAL)
 *
 * Regla: los módulos de alto nivel (negocio) NO deben depender
 * de los de bajo nivel (MySQL, archivos, APIs).
 * Ambos deben depender de una abstracción.
 *
 * Frase didáctica: "El servicio no debería nacer casado con MySQL".
 *
 * PedidoServicio (alto nivel) instancia adentro MySqlPedidoRepositorio (detalle).
 * Están pegados con cemento:
 *  - no podés testear el servicio sin "MySQL"
 *  - no podés guardar en archivo sin reescribir PedidoServicio
 */

class MySqlPedidoRepositorio
{
    public function guardar(string $cliente, float $total): void
    {
        echo "[mysql] INSERT INTO pedidos (cliente, total) VALUES ('{$cliente}', {$total})" . PHP_EOL;
    }
}

class PedidoServicio
{
    private MySqlPedidoRepositorio $repositorio;

    public function __construct()
    {
        // Dependencia concreta creada ADENTRO. Alto nivel → bajo nivel.
        $this->repositorio = new MySqlPedidoRepositorio();
    }

    public function confirmar(string $cliente, float $total): void
    {
        echo "Confirmando pedido de {$cliente}..." . PHP_EOL;
        $this->repositorio->guardar($cliente, $total);
    }
}

echo "=== DIP MAL: el negocio depende del detalle (MySQL) ===" . PHP_EOL;

$servicio = new PedidoServicio();
$servicio->confirmar("Ana", 1500);

echo PHP_EOL;
echo "PedidoServicio está casado con MySqlPedidoRepositorio." . PHP_EOL;
echo "Si mañana guardamos en un archivo, hay que abrir PedidoServicio y cambiarlo." . PHP_EOL;
echo "Mirá el bien.php: el servicio recibe una interfaz por el constructor." . PHP_EOL;
