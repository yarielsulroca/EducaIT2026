<?php

declare(strict_types=1);

namespace Tienda\Services;

use InvalidArgumentException;
use Tienda\Domain\Product;
use Tienda\Repositories\ProductRepository;

/**
 * Servicio de Productos.
 * Contiene reglas de negocio y validaciones (no SQL directo).
 */
final class ProductService
{
    public function __construct(private readonly ProductRepository $repository)
    {
    }

    /**
     * Productos visibles en la landing pública.
     *
     * @return list<Product>
     */
    public function listPublic(): array
    {
        return $this->repository->findActive();
    }

    /**
     * Productos para el panel admin.
     *
     * @return list<Product>
     */
    public function listAll(): array
    {
        return $this->repository->findAll();
    }

    /**
     * Obtiene un producto o lanza excepción si no existe.
     */
    public function get(int $id): Product
    {
        $product = $this->repository->findById($id);

        if ($product === null) {
            throw new InvalidArgumentException('Producto no encontrado.');
        }

        return $product;
    }

    /**
     * Valida y crea un producto.
     *
     * @param array<string, mixed> $data Datos crudos del formulario
     */
    public function create(array $data): int
    {
        $product = $this->hydrateFromInput($data);

        return $this->repository->create($product);
    }

    /**
     * Valida y actualiza un producto.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): void
    {
        $existing = $this->get($id);
        $product = $this->hydrateFromInput($data, $existing->id);
        $this->repository->update($product);
    }

    /**
     * Elimina un producto.
     */
    public function delete(int $id): void
    {
        $this->get($id);
        $this->repository->delete($id);
    }

    /**
     * Convierte y valida el input del formulario a entidad Product.
     *
     * @param array<string, mixed> $data
     */
    private function hydrateFromInput(array $data, ?int $id = null): Product
    {
        $nombre = trim((string) ($data['nombre'] ?? ''));
        $descripcion = trim((string) ($data['descripcion'] ?? ''));
        $precio = (float) str_replace(',', '.', (string) ($data['precio'] ?? '0'));
        $stock = (int) ($data['stock'] ?? 0);
        $imagenUrl = trim((string) ($data['imagen_url'] ?? ''));
        $activo = isset($data['activo']) && (string) $data['activo'] === '1';

        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre es obligatorio.');
        }

        if (mb_strlen($nombre) > 120) {
            throw new InvalidArgumentException('El nombre no puede superar 120 caracteres.');
        }

        if ($precio < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }

        if ($stock < 0) {
            throw new InvalidArgumentException('El stock no puede ser negativo.');
        }

        if ($imagenUrl !== '' && filter_var($imagenUrl, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('La URL de imagen no es válida.');
        }

        return new Product(
            id: $id,
            nombre: $nombre,
            descripcion: $descripcion,
            precio: $precio,
            stock: $stock,
            imagenUrl: $imagenUrl !== '' ? $imagenUrl : null,
            activo: $activo,
        );
    }
}
