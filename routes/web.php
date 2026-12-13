<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculadoraController;

Route::get('/', [CalculadoraController::class, 'index'])
    ->name('calculadora.index');

Route::post('/calculadora', [CalculadoraController::class, 'calcular'])
    ->name('calculadora.calcular');
