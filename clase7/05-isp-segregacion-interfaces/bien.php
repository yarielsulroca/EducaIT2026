<?php

/**
 * I — Segregación de Interfaces (BIEN)
 *
 * Se corta la interfaz gorda en contratos chicos.
 * Cada clase implementa SOLO lo que realmente sabe hacer.
 *
 * Frase didáctica: "Pagable, Empaquetable, Enviable, Descargable: cada uno pide lo suyo".
 *
 * PedidoFisico no conoce descargar().
 * PedidoDigital no conoce empaquetar().
 * Nadie implementa métodos vacíos ni tira excepciones "porque no aplica".
 */

interface Pagable
{
    public function pagar(): void;
}

interface Empaquetable
{
    public function empaquetar(): void;
}

interface Enviable
{
    public function enviarPorCorreo(): void;
}

interface Descargable
{
    public function descargar(): void;
}

class PedidoFisico implements Pagable, Empaquetable, Enviable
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
}

class PedidoDigital implements Pagable, Descargable
{
    public function pagar(): void
    {
        echo "Pedido digital pagado." . PHP_EOL;
    }

    public function descargar(): void
    {
        echo "Link de descarga generado." . PHP_EOL;
    }
}

function cobrar(Pagable $pedido): void
{
    $pedido->pagar();
}

function despachar(Empaquetable $pedido): void
{
    $pedido->empaquetar();
}

function entregarArchivo(Descargable $pedido): void
{
    $pedido->descargar();
}

echo "=== ISP BIEN: cada clase depende solo de lo que usa ===" . PHP_EOL;

$remera = new PedidoFisico();
$ebook = new PedidoDigital();

cobrar($remera);          // los dos son Pagable
cobrar($ebook);

echo PHP_EOL;

despachar($remera);       // solo el físico
$remera->enviarPorCorreo();

echo PHP_EOL;

entregarArchivo($ebook);  // solo el digital

// despachar($ebook);      // ERROR de tipos: el digital NO es Empaquetable
// entregarArchivo($remera); // ERROR de tipos: el físico NO es Descargable

echo PHP_EOL;
echo "cobrar() pide Pagable: físico y digital sirven." . PHP_EOL;
echo "despachar() pide Empaquetable: el eBook ni aparece." . PHP_EOL;
echo "Nadie implementa un método que no usa." . PHP_EOL;
