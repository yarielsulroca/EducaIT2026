<?php

/**
 * S — Principio de Responsabilidad Única (BIEN)
 *
 * Cada clase tiene UNA razón para cambiar:
 *  - Pedido              → datos y reglas del pedido
 *  - PedidoRepositorio   → cómo se guarda
 *  - NotificadorEmail    → cómo se avisa al cliente
 *
 * Frase didáctica: "Pedido solo sabe QUÉ es el pedido; otros se ocupan de guardarlo y avisarlo".
 *
 * Si cambia el mail, tocás NotificadorEmail.
 * Si cambia el archivo, tocás PedidoRepositorio.
 * Pedido no se entera.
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function resumen(): string
    {
        return "{$this->cliente};{$this->total};{$this->email}";
    }
}

class PedidoRepositorio
{
    private string $ruta;

    public function __construct(string $ruta)
    {
        $this->ruta = $ruta;
    }

    public function guardar(Pedido $pedido): void
    {
        file_put_contents($this->ruta, $pedido->resumen() . PHP_EOL, FILE_APPEND);
        echo "[archivo] Pedido guardado en " . basename($this->ruta) . PHP_EOL;
    }
}

class NotificadorEmail
{
    public function confirmar(Pedido $pedido): void
    {
        echo "[mail] Para: {$pedido->getEmail()}" . PHP_EOL;
        echo "[mail] Hola {$pedido->getCliente()}, tu pedido de \${$pedido->getTotal()} fue confirmado." . PHP_EOL;
    }
}

echo "=== SRP BIEN: cada clase hace una sola cosa ===" . PHP_EOL;

$pedido = new Pedido("Ana", 1500.0, "ana@mail.com");
$repo = new PedidoRepositorio(__DIR__ . '/pedidos-bien.txt');
$mail = new NotificadorEmail();

$repo->guardar($pedido);
$mail->confirmar($pedido);

echo PHP_EOL;
echo "Pedido no sabe nada de archivos ni de mails." . PHP_EOL;
echo "Mañana podés cambiar el notificador y Pedido sigue igual." . PHP_EOL;
