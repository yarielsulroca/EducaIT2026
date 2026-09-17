<?php

use App\Infrastructure\Persistence\Eloquent\ProductoModel;

describe('index', function () {
    it('renders the store catalog with product details', function () {
        ProductoModel::factory()->create([
            'nombre' => 'Café en grano',
            'descripcion' => 'Bolsa de un kilo tostado medio',
            'precio' => '99.99',
            'stock' => 12,
        ]);

        $this->get(route('catalogo.index'))
            ->assertOk()
            ->assertSee('Productos de la tienda')
            ->assertSee('Café en grano')
            ->assertSee('Bolsa de un kilo tostado medio')
            ->assertSee('$99,99')
            ->assertSee('12 u.')
            ->assertSee('Disponible');
    });

    it('still lists a product when stock is zero', function () {
        ProductoModel::factory()->create([
            'nombre' => 'Sal fina',
            'stock' => 0,
        ]);

        $this->get(route('catalogo.index'))
            ->assertOk()
            ->assertSee('Sal fina')
            ->assertSee('Agotado');
    });

    it('renders the empty catalog message when there are no products', function () {
        $this->get(route('catalogo.index'))
            ->assertOk()
            ->assertSee('Todavía no hay productos para mostrar.');
    });

    it('escapes dangerous product names in the catalog', function () {
        ProductoModel::factory()->create([
            'nombre' => '<script>alert("xss")</script>',
            'descripcion' => 'Yerba <b>mate</b>',
        ]);

        $this->get(route('catalogo.index'))
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertDontSee('<b>mate</b>', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertSee('&lt;b&gt;mate&lt;/b&gt;', false);
    });
});

describe('show', function () {
    it('renders the product detail page', function () {
        $producto = ProductoModel::factory()->create([
            'nombre' => 'Yerba mate',
            'descripcion' => 'Paquete de medio kilo',
            'precio' => '12.30',
            'stock' => 8,
            'peso' => '0.50',
        ]);

        $this->get(route('catalogo.show', $producto->id))
            ->assertOk()
            ->assertSee('Yerba mate')
            ->assertSee('Paquete de medio kilo')
            ->assertSee('$12,30')
            ->assertSee('8 u.')
            ->assertSee('0,50 kg')
            ->assertSee('#'.$producto->id)
            ->assertSee('Poco stock');
    });

    it('renders related products on the detail page', function () {
        $producto = ProductoModel::factory()->create(['nombre' => 'Azúcar']);
        ProductoModel::factory()->create(['nombre' => 'Harina 000']);

        $this->get(route('catalogo.show', $producto->id))
            ->assertOk()
            ->assertSee('También en la tienda')
            ->assertSee('Harina 000');
    });

    it('returns 404 when the product does not exist', function () {
        $this->get('/productos/999')
            ->assertNotFound()
            ->assertSee('No encontramos ese producto')
            ->assertSee('Producto no encontrado.');
    });
});
