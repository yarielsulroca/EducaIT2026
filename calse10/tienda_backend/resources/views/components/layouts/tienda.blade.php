@props([
    'title' => 'Tienda',
])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-24 left-[-4rem] h-72 w-72 rounded-full bg-accent/20 blur-3xl"></div>
        <div class="absolute top-64 right-[-5rem] h-80 w-80 rounded-full bg-amber-200/40 blur-3xl"></div>
    </div>

    <header class="relative border-b border-stone-200/80 bg-paper/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('catalogo.index') }}" class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-ink text-sm font-semibold text-paper">T</span>
                <span class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold tracking-tight">Tienda</span>
                    <span class="text-xs text-stone-500">Catálogo de productos</span>
                </span>
            </a>
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('catalogo.index') }}" class="rounded-full bg-ink px-4 py-2 font-medium text-paper">Catálogo</a>
            </nav>
        </div>
    </header>

    <main class="relative mx-auto max-w-6xl px-4 py-10">
        {{ $slot }}
    </main>

    <footer class="relative mt-8 border-t border-stone-200/80">
        <p class="mx-auto max-w-6xl px-4 py-6 text-sm text-stone-500">Los productos salen de la misma base que clase 5.</p>
    </footer>
</body>
</html>
