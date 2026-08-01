<?php

namespace Database\Seeders;

use App\Models\Animal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Los tres animales de las diapositivas, para que el refugio no parta vacío.
     */
    public function run(): void
    {
        Animal::create(['nombre' => 'Firulais', 'edad' => 3, 'especie' => 'perro']);
        Animal::create(['nombre' => 'Michi', 'edad' => 2, 'especie' => 'gato']);
        Animal::create(['nombre' => 'Lola', 'edad' => 4, 'especie' => 'pajaro']);
    }
}
