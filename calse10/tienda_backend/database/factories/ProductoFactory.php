<?php

namespace Database\Factories;

use App\Infrastructure\Persistence\Eloquent\ProductoModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoModel>
 */
class ProductoFactory extends Factory
{
    protected $model = ProductoModel::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->words(3, true),
            'descripcion' => fake()->sentence(),
            'precio' => fake()->randomFloat(2, 1, 1000),
            'stock' => fake()->numberBetween(0, 500),
            'peso' => fake()->randomFloat(2, 0.1, 100),
        ];
    }
}
