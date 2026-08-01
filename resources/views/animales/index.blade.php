@extends('layouts.app')

@section('titulo', 'Refugio')

@section('contenido')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Refugio</h1>

        <a href="{{ route('animales.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            + Agregar animal
        </a>
    </div>

    @if ($animales->isEmpty())
        <p class="mt-8 text-slate-500">Todavía no hay animales en el refugio.</p>
    @else
        <table class="mt-6 w-full rounded-lg bg-white text-sm shadow-sm">
            @foreach ($animales as $animal)
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="px-4 py-3 font-medium">{{ $animal->nombre }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $animal->especie }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $animal->edad }} años</td>
                    <td class="px-4 py-3">
                        @if ($animal->adoptado)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs text-emerald-800">Adoptado</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">En el refugio</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('animales.edit', $animal) }}"
                           class="rounded-md border border-slate-200 px-3 py-1.5 hover:bg-slate-50">
                            Editar
                        </a>

                        {{-- El botón desaparece si ya está adoptado. --}}
                        @unless ($animal->adoptado)
                            <form method="POST" action="{{ route('animales.adoptar', $animal) }}" class="inline">
                                @csrf
                                @method('PATCH')

                                <button class="rounded-md border border-slate-200 px-3 py-1.5 hover:bg-slate-50">
                                    Adoptar
                                </button>
                            </form>
                        @endunless

                        <form method="POST" action="{{ route('animales.destroy', $animal) }}" class="inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('¿Eliminar la ficha?')"
                                    class="rounded-md border border-red-200 px-3 py-1.5 text-red-700 hover:bg-red-50">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection
