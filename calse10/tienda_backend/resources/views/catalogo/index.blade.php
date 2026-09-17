@php
    /** @var list<\App\Domain\Producto\Entities\Producto> $productos */
    /** @var int $total */
@endphp

<x-layouts.tienda title="Catálogo · Tienda">
    <section class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div class="flex max-w-2xl flex-col gap-3">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Vitrina</p>
            <h1 class="text-4xl font-semibold tracking-tight md:text-5xl">Productos de la tienda</h1>
            <p class="text-stone-600">Nombre, descripción, precio, stock y peso. Tocá una tarjeta para ver el detalle.</p>
        </div>
        <p class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm text-stone-600">{{ $total }} {{ $total === 1 ? 'producto' : 'productos' }}</p>
    </section>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($productos as $producto)
            <x-tarjeta-producto :producto="$producto" />
        @empty
            <p class="col-span-full rounded-3xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center text-stone-500">
                Todavía no hay productos para mostrar.
            </p>
        @endforelse
    </div>
</x-layouts.tienda>
