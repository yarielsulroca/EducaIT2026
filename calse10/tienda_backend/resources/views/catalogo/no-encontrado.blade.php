<x-layouts.tienda title="Producto no encontrado · Tienda">
    <section class="mx-auto flex max-w-xl flex-col items-start gap-4 rounded-3xl border border-stone-200 bg-white p-10">
        <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">404</p>
        <h1 class="text-3xl font-semibold tracking-tight">No encontramos ese producto</h1>
        <p class="text-stone-600">{{ $mensaje ?? 'Producto no encontrado.' }}</p>
        <a href="{{ route('catalogo.index') }}" class="rounded-full bg-ink px-4 py-2 text-sm font-medium text-paper">Volver al catálogo</a>
    </section>
</x-layouts.tienda>
