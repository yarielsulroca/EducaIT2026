<?php

/**
 * S — Principio de Responsabilidad Única (MAL)
 *
 * Regla: una clase debe tener UNA sola razón para cambiar.
 *
 * Frase didáctica: "Pedido no puede ser cajero, archivista y cartero al mismo tiempo".
 *
 * Acá Pedido hace TRES trabajos distintos:
 *  1) Conoce los datos del pedido (negocio)
 *  2) Guarda el pedido en un archivo (persistencia)
 *  3) "Envía" un mail de confirmación (notificación)
 *
 * ¿Por qué está mal?
 * - Si cambia el formato del archivo, hay que tocar Pedido.
 * - Si cambia el texto del mail, hay que tocar Pedido.
 * - Si cambia cómo se calcula el total, también hay que tocar Pedido.
 * Tres razones para cambiar = tres motivos de bug en el mismo lugar.
 */

class Pedido
{
    private string $cliente;
    private float $total;
    private string $email;

    public function __construct(string $cliente, float $total, string $email)
    {
        $this->cliente = $cliente;
        $this->total = $total;
        $this->email = $email;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    // Responsabilidad 2: persistencia (NO le corresponde a Pedido)
    public function guardarEnArchivo(): void
    {
        $linea = "{$this->cliente};{$this->total};{$this->email}" . PHP_EOL;
        file_put_contents(__DIR__ . '/pedidos-mal.txt', $linea, FILE_APPEND);
        echo "[archivo] Pedido guardado en pedidos-mal.txt" . PHP_EOL;
    }

    // Responsabilidad 3: notificación (NO le corresponde a Pedido)
    public function enviarEmailConfirmacion(): void
    {
        echo "[mail] Para: {$this->email}" . PHP_EOL;
        echo "[mail] Hola {$this->cliente}, tu pedido de \${$this->total} fue confirmado." . PHP_EOL;
    }
}

echo "=== SRP MAL: una clase con varias responsabilidades ===" . PHP_EOL;

$pedido = new Pedido("Ana", 1500.0, "ana@mail.com");
$pedido->guardarEnArchivo();
$pedido->enviarEmailConfirmacion();

echo PHP_EOL;
echo "Problema: si mañana el mail pasa a WhatsApp, tenés que editar Pedido." . PHP_EOL;
echo "Mirá el bien.php de esta carpeta para ver la separación." . PHP_EOL;
