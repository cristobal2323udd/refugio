@extends('layouts.app')

@section('titulo', 'Editar a ' . $animal->nombre)

@section('contenido')
    <h1 class="text-2xl font-bold">Editar a {{ $animal->nombre }}</h1>

    <form method="POST" action="{{ route('animales.update', $animal) }}" class="mt-6 max-w-sm space-y-4">
        @csrf
        {{-- Un formulario HTML solo sabe hacer GET y POST. Este campo escondido
             le dice a Laravel cuál es el verbo de verdad. --}}
        @method('PUT')

        <div>
            <label class="block text-sm font-medium">Nombre</label>
            <input name="nombre" value="{{ old('nombre', $animal->nombre) }}"
                   class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            @error('nombre') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Edad</label>
            <input name="edad" value="{{ old('edad', $animal->edad) }}"
                   class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            @error('edad') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Este campo tiene que ir: update() valida las mismas reglas que store(),
             y ahí especie es obligatoria. --}}
        <div>
            <label class="block text-sm font-medium">Especie</label>
            <select name="especie" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="perro" @selected(old('especie', $animal->especie) === 'perro')>perro</option>
                <option value="gato" @selected(old('especie', $animal->especie) === 'gato')>gato</option>
                <option value="pajaro" @selected(old('especie', $animal->especie) === 'pajaro')>pájaro</option>
                <option value="conejo" @selected(old('especie', $animal->especie) === 'conejo')>conejo</option>
            </select>
            @error('especie') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Guardar cambios
            </button>

            <a href="{{ route('animales.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">
                Cancelar
            </a>
        </div>
    </form>
@endsection
