<?php

/**
 * D — Inversión de Dependencias (BIEN)
 *
 * PedidoServicio depende de PedidoRepositorio (abstracción).
 * MySqlPedidoRepositorio y ArchivoPedidoRepositorio dependen de ESA misma interfaz.
 *
 * Inyección de dependencias: el repositorio se PASA por el constructor.
 * El servicio no lo crea. Quien arma el programa decide el detalle.
 *
 * Frase didáctica: "El negocio pide un repositorio; no le importa si es MySQL o un archivo".
 *
 * Alto nivel (PedidoServicio)  ──depende──►  PedidoRepositorio (interfaz)
 * Bajo nivel (MySQL / Archivo) ──depende──►  PedidoRepositorio (interfaz)
 */

interface PedidoRepositorio
{
    public function guardar(string $cliente, float $total): void;
}

class MySqlPedidoRepositorio implements PedidoRepositorio
{
    public function guardar(string $cliente, float $total): void
    {
        echo "[mysql] INSERT INTO pedidos (cliente, total) VALUES ('{$cliente}', {$total})" . PHP_EOL;
    }
}

class ArchivoPedidoRepositorio implements PedidoRepositorio
{
    private string $ruta;

    public function __construct(string $ruta)
    {
        $this->ruta = $ruta;
    }

    public function guardar(string $cliente, float $total): void
    {
        file_put_contents($this->ruta, "{$cliente};{$total}" . PHP_EOL, FILE_APPEND);
        echo "[archivo] Pedido guardado en " . basename($this->ruta) . PHP_EOL;
    }
}

class PedidoServicio
{
    private PedidoRepositorio $repositorio;

    // Inyección: llega CUALQUIER implementación de la interfaz
    public function __construct(PedidoRepositorio $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function confirmar(string $cliente, float $total): void
    {
        echo "Confirmando pedido de {$cliente}..." . PHP_EOL;
        $this->repositorio->guardar($cliente, $total);
    }
}

echo "=== DIP BIEN: el negocio depende de la interfaz, no del detalle ===" . PHP_EOL;

echo PHP_EOL . "-- Con MySQL (simulado) --" . PHP_EOL;
$servicioMysql = new PedidoServicio(new MySqlPedidoRepositorio());
$servicioMysql->confirmar("Ana", 1500);

echo PHP_EOL . "-- Con archivo: MISMO servicio, otro detalle --" . PHP_EOL;
$servicioArchivo = new PedidoServicio(
    new ArchivoPedidoRepositorio(__DIR__ . '/pedidos-dip.txt')
);
$servicioArchivo->confirmar("Luis", 2200);

echo PHP_EOL;
echo "PedidoServicio no cambió ni una línea entre un caso y el otro." . PHP_EOL;
echo "Invertimos la dependencia: el detalle se adapta a la abstracción." . PHP_EOL;
