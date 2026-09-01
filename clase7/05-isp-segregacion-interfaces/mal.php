<?php

/**
 * I — Segregación de Interfaces (MAL)
 *
 * Regla: mejor muchas interfaces chicas y específicas que una gorda y general.
 * Nadie debería verse obligado a implementar métodos que no usa.
 *
 * Frase didáctica: "Si no empaquetás, no firmes empaquetar()".
 *
 * PedidoOperaciones es una interfaz "god": mezcla pagar, empaquetar, enviar y descargar.
 * PedidoFisico no descarga. PedidoDigital no empaqueta ni envía por correo.
 * Los dos tienen que mentir (métodos vacíos o excepciones) para "cumplir" el contrato.
 */

interface PedidoOperaciones
{
    public function pagar(): void;

    public function empaquetar(): void;

    public function enviarPorCorreo(): void;

    public function descargar(): void;
}

class PedidoFisico implements PedidoOperaciones
{
    public function pagar(): void
    {
        echo "Pedido físico pagado." . PHP_EOL;
    }

    public function empaquetar(): void
    {
        echo "Caja armada y etiquetada." . PHP_EOL;
    }

    public function enviarPorCorreo(): void
    {
        echo "Enviado por correo postal." . PHP_EOL;
    }

    // Método que NO usa: obligado por la interfaz gorda
    public function descargar(): void
    {
        throw new RuntimeException("Un pedido físico no se descarga");
    }
}

class PedidoDigital implements PedidoOperaciones
{
    public function pagar(): void
    {
        echo "Pedido digital pagado." . PHP_EOL;
    }

    public function descargar(): void
    {
        echo "Link de descarga generado." . PHP_EOL;
    }

    public function empaquetar(): void
    {
        throw new RuntimeException("Un eBook no se empaqueta");
    }

    public function enviarPorCorreo(): void
    {
        throw new RuntimeException("Un eBook no se envía por correo postal");
    }
}

echo "=== ISP MAL: interfaz gorda, clases obligadas a mentir ===" . PHP_EOL;

$remera = new PedidoFisico();
$remera->pagar();
$remera->empaquetar();
$remera->enviarPorCorreo();

echo PHP_EOL;

$ebook = new PedidoDigital();
$ebook->pagar();
$ebook->descargar();

try {
    $ebook->empaquetar();
} catch (RuntimeException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;
echo "PedidoDigital implementa empaquetar() solo porque la interfaz lo exige." . PHP_EOL;
echo "Eso es un olor a ISP roto. Mirá el bien.php: interfaces chicas." . PHP_EOL;
