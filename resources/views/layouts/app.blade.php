{{-- El marco que comparten todas las páginas. Es el mismo layout de la clase 9,
     con el menú apuntando a las rutas del refugio. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Refugio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">

    <nav class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-3xl gap-6 px-6 py-4 font-medium">
            <a href="{{ route('animales.index') }}">Refugio</a>
            <a href="{{ route('animales.create') }}">Agregar animal</a>
        </div>
    </nav>

    <main class="mx-auto max-w-3xl px-6 py-10">
        {{-- El mensaje que dejan los redirect()->with('ok', ...) del controlador.
             Se muestra una sola vez y después desaparece solo. --}}
        @if (session('ok'))
            <p class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-emerald-800 ring-1 ring-emerald-200">
                {{ session('ok') }}
            </p>
        @endif

        @yield('contenido')
    </main>

    <footer class="mx-auto max-w-3xl px-6 py-6 text-sm text-slate-500">
        IIP323W · 2026
    </footer>
</body>
</html>
