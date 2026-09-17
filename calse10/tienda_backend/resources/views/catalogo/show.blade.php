@php
    /** @var \App\Domain\Producto\Entities\Producto $producto */
    /** @var list<\App\Domain\Producto\Entities\Producto> $otros */
    $agotado = $producto->estaAgotado();
    $stockBajo = $producto->tieneStockBajo();
    $precio = number_format((float) $producto->precio, 2, ',', '.');
    $peso = $producto->peso === null ? null : number_format((float) $producto->peso, 2, ',', '.');
    $inicial = mb_strtoupper(mb_substr($producto->nombre, 0, 1));
    $gradientes = [
        'from-amber-400 to-orange-500',
        'from-emerald-400 to-teal-600',
        'from-sky-400 to-indigo-500',
        'from-rose-400 to-pink-600',
        'from-violet-400 to-purple-600',
        'from-lime-400 to-green-600',
    ];
    $gradiente = $gradientes[($producto->id ?? 0) % count($gradientes)];
@endphp

<x-layouts.tienda :title="$producto->nombre.' · Tienda'">
    <a href="{{ route('catalogo.index') }}" class="mb-8 inline-flex text-sm font-medium text-stone-500 transition hover:text-ink">← Volver al catálogo</a>

    <article class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br {{ $gradiente }} min-h-72 shadow-lg">
            <span class="absolute bottom-8 left-8 text-8xl font-semibold text-white/90">{{ $inicial }}</span>
            <span @class([
                'absolute top-6 right-6 rounded-full px-3 py-1 text-xs font-semibold',
                'bg-red-600 text-white' => $agotado,
                'bg-amber-300 text-ink' => $stockBajo,
                'bg-emerald-300 text-ink' => ! $agotado && ! $stockBajo,
            ])>
                {{ $agotado ? 'Agotado' : ($stockBajo ? 'Poco stock' : 'Disponible') }}
            </span>
        </div>

        <div class="flex flex-col gap-6 rounded-3xl border border-stone-200/80 bg-white p-8 shadow-sm">
            <div class="flex flex-col gap-3">
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Detalle</p>
                <h1 class="text-4xl font-semibold tracking-tight">{{ $producto->nombre }}</h1>
                <p class="text-3xl font-semibold">${{ $precio }}</p>
            </div>

            <div class="flex flex-col gap-2">
                <h2 class="text-sm font-medium text-stone-500">Descripción</h2>
                <p class="leading-7 text-stone-700">{{ $producto->descripcion }}</p>
            </div>

            <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-cream px-4 py-3">
                    <dt class="text-xs uppercase tracking-wide text-stone-500">Stock</dt>
                    <dd class="mt-1 text-lg font-semibold">{{ $producto->stock }} u.</dd>
                </div>
                <div class="rounded-2xl bg-cream px-4 py-3">
                    <dt class="text-xs uppercase tracking-wide text-stone-500">Peso</dt>
                    <dd class="mt-1 text-lg font-semibold">{{ $peso === null ? '—' : $peso.' kg' }}</dd>
                </div>
                <div class="rounded-2xl bg-cream px-4 py-3">
                    <dt class="text-xs uppercase tracking-wide text-stone-500">Código</dt>
                    <dd class="mt-1 text-lg font-semibold">#{{ $producto->id }}</dd>
                </div>
            </dl>
        </div>
    </article>

    @if ($otros !== [])
        <section class="mt-14 flex flex-col gap-6">
            <h2 class="text-2xl font-semibold tracking-tight">También en la tienda</h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($otros as $otro)
                    <x-tarjeta-producto :producto="$otro" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.tienda>
