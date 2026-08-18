<?php

declare(strict_types=1);

namespace Tienda\Repositories;

use PDO;
use Tienda\Domain\Product;

/**
 * Repositorio de Productos.
 * Única capa que habla con la base de datos (SQL).
 */
final class ProductRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * Lista productos para la landing (solo activos).
     *
     * @return list<Product>
     */
    public function findActive(): array
    {
        $sql = 'SELECT * FROM productos WHERE activo = 1 ORDER BY id DESC';
        $stmt = $this->db->query($sql);

        return array_map(
            static fn(array $row): Product => Product::fromRow($row),
            $stmt->fetchAll()
        );
    }

    /**
     * Lista todos los productos (panel admin).
     *
     * @return list<Product>
     */
    public function findAll(): array
    {
        $sql = 'SELECT * FROM productos ORDER BY id DESC';
        $stmt = $this->db->query($sql);

        return array_map(
            static fn(array $row): Product => Product::fromRow($row),
            $stmt->fetchAll()
        );
    }

    /**
     * Busca un producto por ID.
     */
    public function findById(int $id): ?Product
    {
        $sql = 'SELECT * FROM productos WHERE id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : Product::fromRow($row);
    }

    /**
     * Inserta un producto nuevo y devuelve el ID generado.
     */
    public function create(Product $product): int
    {
        $sql = 'INSERT INTO productos (nombre, descripcion, precio, stock, imagen_url, activo)
                VALUES (:nombre, :descripcion, :precio, :stock, :imagen_url, :activo)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nombre' => $product->nombre,
            'descripcion' => $product->descripcion,
            'precio' => $product->precio,
            'stock' => $product->stock,
            'imagen_url' => $product->imagenUrl,
            'activo' => $product->activo ? 1 : 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Product $product): bool
    {
        if ($product->id === null) {
            return false;
        }

        $sql = 'UPDATE productos
                SET nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    imagen_url = :imagen_url,
                    activo = :activo
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $product->id,
            'nombre' => $product->nombre,
            'descripcion' => $product->descripcion,
            'precio' => $product->precio,
            'stock' => $product->stock,
            'imagen_url' => $product->imagenUrl,
            'activo' => $product->activo ? 1 : 0,
        ]);
    }

    /**
     * Elimina un producto por ID.
     */
    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM productos WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
