<?php

use App\Http\Controllers\Alumnos\AlumnoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Maestros\MaestroController;
use App\Http\Controllers\Materias\MateriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('inicio');

Route::get('alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
Route::get('alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
Route::post('alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
Route::get('alumnos/{alumno}', [AlumnoController::class, 'show'])->name('alumnos.show');
Route::get('alumnos/{alumno}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');
Route::put('alumnos/{alumno}', [AlumnoController::class, 'update'])->name('alumnos.update');
Route::delete('alumnos/{alumno}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');

Route::get('maestros', [MaestroController::class, 'index'])->name('maestros.index');
Route::get('maestros/create', [MaestroController::class, 'create'])->name('maestros.create');
Route::post('maestros', [MaestroController::class, 'store'])->name('maestros.store');
Route::get('maestros/{maestro}', [MaestroController::class, 'show'])->name('maestros.show');
Route::get('maestros/{maestro}/edit', [MaestroController::class, 'edit'])->name('maestros.edit');
Route::put('maestros/{maestro}', [MaestroController::class, 'update'])->name('maestros.update');
Route::delete('maestros/{maestro}', [MaestroController::class, 'destroy'])->name('maestros.destroy');

Route::get('materias', [MateriaController::class, 'index'])->name('materias.index');
Route::get('materias/create', [MateriaController::class, 'create'])->name('materias.create');
Route::post('materias', [MateriaController::class, 'store'])->name('materias.store');
Route::get('materias/{materia}', [MateriaController::class, 'show'])->name('materias.show');
Route::get('materias/{materia}/edit', [MateriaController::class, 'edit'])->name('materias.edit');
Route::put('materias/{materia}', [MateriaController::class, 'update'])->name('materias.update');
Route::delete('materias/{materia}', [MateriaController::class, 'destroy'])->name('materias.destroy');
