<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\MainController;

Route::get('/', [MainController::class, 'index'])->name('main.index');

Route::get('alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
Route::post('alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
Route::get('alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
Route::get('alumnos/{alumno}', [AlumnoController::class, 'show'])->name('alumnos.show');
Route::get('alumnos/{alumno}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');
Route::put('alumnos/{alumno}', [AlumnoController::class, 'update'])->name('alumnos.update');
Route::delete('alumnos/{alumno}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');
Route::get('alumnos/{alumno}/foto', [AlumnoController::class, 'mostrarFoto'])->name('alumnos.foto');