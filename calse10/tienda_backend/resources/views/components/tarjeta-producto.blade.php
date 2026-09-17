@props([
    'producto',
])

@php
    /** @var \App\Domain\Producto\Entities\Producto $producto */
    $agotado = $producto->estaAgotado();
    $stockBajo = $producto->tieneStockBajo();
    $gradientes = [
        'from-amber-400 to-orange-500',
        'from-emerald-400 to-teal-600',
        'from-sky-400 to-indigo-500',
        'from-rose-400 to-pink-600',
        'from-violet-400 to-purple-600',
        'from-lime-400 to-green-600',
    ];
    $gradiente = $gradientes[($producto->id ?? 0) % count($gradientes)];
    $precio = number_format((float) $producto->precio, 2, ',', '.');
    $inicial = mb_strtoupper(mb_substr($producto->nombre, 0, 1));
@endphp

<a href="{{ route('catalogo.show', $producto->id) }}" {{ $attributes->merge([
    'class' => 'group flex flex-col overflow-hidden rounded-3xl border border-stone-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-accent/50 hover:shadow-lg hover:shadow-amber-900/10',
]) }}>
    <div class="relative h-40 overflow-hidden bg-gradient-to-br {{ $gradiente }}">
        <span class="absolute bottom-4 left-5 text-5xl font-semibold text-white/90">{{ $inicial }}</span>
        <span @class([
            'absolute top-4 right-4 rounded-full px-3 py-1 text-xs font-semibold',
            'bg-red-600 text-white' => $agotado,
            'bg-amber-300 text-ink' => $stockBajo,
            'bg-emerald-300 text-ink' => ! $agotado && ! $stockBajo,
        ])>
            {{ $agotado ? 'Agotado' : ($stockBajo ? 'Poco stock' : 'Disponible') }}
        </span>
    </div>
    <div class="flex flex-1 flex-col gap-3 p-5">
        <h2 class="text-lg font-semibold tracking-tight text-ink">{{ $producto->nombre }}</h2>
        <p class="min-h-10 text-sm leading-6 text-stone-500">{{ \Illuminate\Support\Str::limit($producto->descripcion, 90) }}</p>
        <div class="mt-auto flex items-end justify-between gap-3 pt-2">
            <p class="text-2xl font-semibold tracking-tight">${{ $precio }}</p>
            <p class="text-sm text-stone-500">{{ $producto->stock }} u.</p>
        </div>
    </div>
</a>
