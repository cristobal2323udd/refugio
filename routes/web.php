<?php

use App\Http\Controllers\AnimalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('animales.index'));

Route::get('/animales',                    [AnimalController::class, 'index'])->name('animales.index');
Route::get('/animales/crear',              [AnimalController::class, 'create'])->name('animales.create');
Route::post('/animales',                   [AnimalController::class, 'store'])->name('animales.store');
Route::get('/animales/{animal}/editar',    [AnimalController::class, 'edit'])->name('animales.edit');
Route::put('/animales/{animal}',           [AnimalController::class, 'update'])->name('animales.update');
Route::patch('/animales/{animal}/adoptar', [AnimalController::class, 'adoptar'])->name('animales.adoptar');
Route::delete('/animales/{animal}',        [AnimalController::class, 'destroy'])->name('animales.destroy');
