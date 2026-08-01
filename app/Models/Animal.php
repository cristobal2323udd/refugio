<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    // El pluralizador de Laravel es inglés: de Animal deduce "animals".
    // Nuestra tabla se llama animales, así que hay que decirlo.
    protected $table = 'animales';

    // Los campos que se pueden llenar de una vez con los datos del formulario.
    protected $fillable = ['nombre', 'edad', 'especie', 'adoptado'];
}
