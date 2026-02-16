<?php

use App\Http\Controllers\Api\MateriaApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('materias', MateriaApiController::class)->names('api.materias');
