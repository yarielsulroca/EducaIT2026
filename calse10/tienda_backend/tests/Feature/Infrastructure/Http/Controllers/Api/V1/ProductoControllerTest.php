<?php

use App\Infrastructure\Persistence\Eloquent\ProductoModel;
use Illuminate\Support\Facades\Http;

function fakeSsoSuccess(): void
{
    Http::fake([
        config('services.sso.url').'/api/v1/auth/check' => Http::response([
            'authenticated' => true,
            'user' => ['id' => 1, 'name' => 'Test User', 'email' => 'test@example.com'],
        ], 200),
    ]);
}

function fakeSsoFailure(): void
{
    Http::fake([
        config('services.sso.url').'/api/v1/auth/check' => Http::response([
            'message' => 'Unauthenticated.',
        ], 401),
    ]);
}

describe('index', function () {
    it('returns an empty collection when there are no products', function () {
        $this->getJson('/api/v1/productos')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    });

    it('returns products newest first', function () {
        ProductoModel::factory()->create(['nombre' => 'Producto antiguo']);
        ProductoModel::factory()->create(['nombre' => 'Producto nuevo']);

        $this->getJson('/api/v1/productos')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.nombre', 'Producto nuevo')
            ->assertJsonPath('data.1.nombre', 'Producto antiguo');
    });

    it('does not require authentication', function () {
        ProductoModel::factory()->create();

        $this->getJson('/api/v1/productos')
            ->assertOk();
    });
});

describe('show', function () {
    it('returns the requested product', function () {
        $producto = ProductoModel::factory()->create([
            'nombre' => 'Yerba mate',
            'descripcion' => 'Paquete de 500g',
            'precio' => '12.30',
            'stock' => 8,
            'peso' => '0.50',
        ]);

        $this->getJson("/api/v1/productos/{$producto->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $producto->id)
            ->assertJsonPath('data.nombre', 'Yerba mate')
            ->assertJsonPath('data.stock', 8);
    });

    it('returns a product with zero stock instead of 404', function () {
        $producto = ProductoModel::factory()->create([
            'nombre' => 'Sal fina',
            'stock' => 0,
        ]);

        $this->getJson("/api/v1/productos/{$producto->id}")
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Sal fina')
            ->assertJsonPath('data.stock', 0);
    });

    it('returns 404 when the product does not exist', function () {
        $this->getJson('/api/v1/productos/999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Producto no encontrado.');
    });

    it('does not require authentication', function () {
        $producto = ProductoModel::factory()->create();

        $this->getJson("/api/v1/productos/{$producto->id}")
            ->assertOk();
    });
});

describe('store', function () {
    it('creates a product and returns 201', function () {
        fakeSsoSuccess();

        $this->postJson('/api/v1/productos', [
            'nombre' => 'Café en grano',
            'descripcion' => 'Bolsa de 1kg',
            'precio' => '99.99',
            'stock' => 10,
            'peso' => '1.00',
        ], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertCreated()
            ->assertJsonPath('data.nombre', 'Café en grano')
            ->assertJsonPath('data.descripcion', 'Bolsa de 1kg')
            ->assertJsonPath('data.precio', '99.99')
            ->assertJsonPath('data.stock', 10)
            ->assertJsonPath('data.peso', '1.00');

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Café en grano',
            'descripcion' => 'Bolsa de 1kg',
            'stock' => 10,
        ]);
    });

    it('ignores a client-provided id when creating a product', function () {
        fakeSsoSuccess();

        $this->postJson('/api/v1/productos', [
            'id' => 999,
            'nombre' => 'Té verde',
            'descripcion' => 'Caja de 20 saquitos',
            'precio' => '15.50',
            'stock' => 4,
        ], [
            'Authorization' => 'Bearer valid-token',
        ])->assertCreated();

        $this->assertDatabaseMissing('productos', ['id' => 999]);
        $this->assertDatabaseHas('productos', ['nombre' => 'Té verde']);
    });

    it('returns 422 when required fields are missing', function () {
        fakeSsoSuccess();

        $this->postJson('/api/v1/productos', [], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'descripcion', 'precio', 'stock'])
            ->assertJsonPath('errors.nombre.0', 'El nombre es obligatorio.')
            ->assertJsonPath('errors.descripcion.0', 'La descripción es obligatoria.')
            ->assertJsonPath('errors.precio.0', 'El precio es obligatorio.')
            ->assertJsonPath('errors.stock.0', 'El stock es obligatorio.');

        $this->assertDatabaseCount('productos', 0);
    });

    it('returns 422 for invalid field values', function (array $payload, string $field, string $message) {
        fakeSsoSuccess();

        $this->postJson('/api/v1/productos', [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
            ...$payload,
        ], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertUnprocessable()
            ->assertJsonPath("errors.{$field}.0", $message);

        $this->assertDatabaseCount('productos', 0);
    })->with([
        'negative price' => [['precio' => -1], 'precio', 'El precio debe ser mayor que 0.'],
        'zero price' => [['precio' => 0], 'precio', 'El precio debe ser mayor que 0.'],
        'price with letters' => [['precio' => '10pesos'], 'precio', 'El precio no puede contener letras.'],
        'negative stock' => [['stock' => -3], 'stock', 'El stock no puede ser negativo.'],
        'non integer stock' => [['stock' => 1.5], 'stock', 'El stock debe ser un entero.'],
        'negative weight' => [['peso' => -0.1], 'peso', 'El peso no puede ser negativo.'],
        'nombre too long' => [['nombre' => str_repeat('a', 256)], 'nombre', 'El nombre no puede superar 255 caracteres.'],
    ]);

    it('returns 401 when no token is provided', function () {
        $this->postJson('/api/v1/productos', [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token no proporcionado.');
    });

    it('returns 401 when the token is invalid', function () {
        fakeSsoFailure();

        $this->postJson('/api/v1/productos', [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
        ], [
            'Authorization' => 'Bearer invalid-token',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token inválido o expirado.');
    });
});

describe('update', function () {
    it('updates the product and persists the changes', function () {
        fakeSsoSuccess();

        $producto = ProductoModel::factory()->create([
            'nombre' => 'Café molido',
            'stock' => 2,
        ]);

        $this->putJson("/api/v1/productos/{$producto->id}", [
            'nombre' => 'Café molido premium',
            'descripcion' => 'Tueste medio',
            'precio' => '45.00',
            'stock' => 20,
            'peso' => '0.25',
        ], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Café molido premium')
            ->assertJsonPath('data.stock', 20);

        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Café molido premium',
            'descripcion' => 'Tueste medio',
            'stock' => 20,
        ]);
    });

    it('returns 404 when updating a missing product', function () {
        fakeSsoSuccess();

        $this->putJson('/api/v1/productos/999', [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
        ], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertNotFound()
            ->assertJsonPath('message', 'Producto no encontrado.');
    });

    it('returns 422 when required fields are missing', function () {
        fakeSsoSuccess();

        $producto = ProductoModel::factory()->create();

        $this->putJson("/api/v1/productos/{$producto->id}", [], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'descripcion', 'precio', 'stock']);
    });

    it('returns 401 when no token is provided', function () {
        $producto = ProductoModel::factory()->create();

        $this->putJson("/api/v1/productos/{$producto->id}", [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token no proporcionado.');
    });

    it('returns 401 when the token is invalid', function () {
        fakeSsoFailure();

        $producto = ProductoModel::factory()->create();

        $this->putJson("/api/v1/productos/{$producto->id}", [
            'nombre' => 'Café',
            'descripcion' => 'Bolsa',
            'precio' => '10.00',
            'stock' => 1,
        ], [
            'Authorization' => 'Bearer invalid-token',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token inválido o expirado.');
    });
});

describe('destroy', function () {
    it('deletes the product and returns 204', function () {
        fakeSsoSuccess();

        $producto = ProductoModel::factory()->create(['nombre' => 'Azúcar']);

        $this->deleteJson("/api/v1/productos/{$producto->id}", [], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertNoContent();

        $this->assertDatabaseMissing('productos', [
            'id' => $producto->id,
        ]);
    });

    it('returns 404 when deleting a missing product', function () {
        fakeSsoSuccess();

        $this->deleteJson('/api/v1/productos/999', [], [
            'Authorization' => 'Bearer valid-token',
        ])
            ->assertNotFound()
            ->assertJsonPath('message', 'Producto no encontrado.');
    });

    it('returns 401 when no token is provided', function () {
        $producto = ProductoModel::factory()->create();

        $this->deleteJson("/api/v1/productos/{$producto->id}")
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token no proporcionado.');
    });

    it('returns 401 when the token is invalid', function () {
        fakeSsoFailure();

        $producto = ProductoModel::factory()->create();

        $this->deleteJson("/api/v1/productos/{$producto->id}", [], [
            'Authorization' => 'Bearer invalid-token',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthorized. Token inválido o expirado.');
    });
});
