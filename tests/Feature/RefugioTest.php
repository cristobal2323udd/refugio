<?php

use App\Models\Animal;

test('la raíz lleva a la lista de animales', function () {
    $this->get('/')->assertRedirect(route('animales.index'));
});

test('la lista muestra los animales del refugio', function () {
    Animal::create(['nombre' => 'Firulais', 'edad' => 3, 'especie' => 'perro']);

    $this->get(route('animales.index'))
        ->assertOk()
        ->assertSee('Firulais')
        ->assertSee('3 años');
});

test('guardar un animal con datos buenos lo deja en la tabla', function () {
    $this->post(route('animales.store'), [
        'nombre'  => 'Michi',
        'edad'    => 2,
        'especie' => 'gato',
    ])->assertRedirect(route('animales.index'));

    expect(Animal::where('nombre', 'Michi')->exists())->toBeTrue();
});

test('un animal sin nombre no se guarda', function () {
    $this->post(route('animales.store'), [
        'nombre'  => '',
        'edad'    => 2,
        'especie' => 'gato',
    ])->assertSessionHasErrors('nombre');

    expect(Animal::count())->toBe(0);
});

test('adoptar marca la columna y deja el mensaje', function () {
    $animal = Animal::create(['nombre' => 'Lola', 'edad' => 4, 'especie' => 'pajaro']);

    $this->patch(route('animales.adoptar', $animal))
        ->assertRedirect(route('animales.index'))
        ->assertSessionHas('ok', 'Lola encontró familia.');

    // Vuelve como 1 y no como true: SQLite no tiene tipo booleano, guarda la
    // columna como tinyint(1). En un @if de Blade da lo mismo, acá no.
    expect($animal->fresh()->adoptado)->toBe(1);
});

test('eliminar saca la ficha', function () {
    $animal = Animal::create(['nombre' => 'Pelusa', 'edad' => 5, 'especie' => 'conejo']);

    $this->delete(route('animales.destroy', $animal))
        ->assertRedirect(route('animales.index'));

    expect(Animal::count())->toBe(0);
});
