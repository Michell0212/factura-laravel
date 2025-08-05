<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\FacturaController;

// Ruta para mostrar el formulario
Route::get('/factura', [FacturaController::class, 'index']);

// Ruta para procesar los datos del formulario
Route::post('/factura', [FacturaController::class, 'calcular']);
