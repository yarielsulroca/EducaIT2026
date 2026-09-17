<?php

namespace App\Infrastructure\Persistence\Eloquent;

use Database\Factories\ProductoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'descripcion', 'precio', 'stock', 'peso'])]
class ProductoModel extends Model
{
    /** @use HasFactory<ProductoFactory> */
    use HasFactory;

    protected $table = 'productos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'peso' => 'decimal:2',
        ];
    }

    protected static function newFactory(): ProductoFactory
    {
        return ProductoFactory::new();
    }
}
