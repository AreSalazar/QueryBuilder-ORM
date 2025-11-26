<?php

use App\Http\Controllers\ConsultaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// http://localhost:8000/api/ejercicio1
Route::get('/ejercicio1',[ConsultaController::class, 'ejercicio1']);

// http://localhost:8000/api/ejercicio2
Route::get('/ejercicio2',[ConsultaController::class, 'ejercicio2']);

// http://localhost:8000/api/ejercicio3
Route::get('/ejercicio3',[ConsultaController::class, 'ejercicio3']);

// http://localhost:8000/api/ejercicio4
Route::get('/ejercicio4',[ConsultaController::class, 'ejercicio4']);

// http://localhost:8000/api/ejercicio5
Route::get('/ejercicio5',[ConsultaController::class, 'ejercicio5']);

// http://localhost:8000/api/ejercicio6
Route::get('/ejercicio6',[ConsultaController::class, 'ejercicio6']);

// http://localhost:8000/api/ejercicio7
Route::get('/ejercicio7',[ConsultaController::class, 'ejercicio7']);

// http://localhost:8000/api/ejercicio8
Route::get('/ejercicio8',[ConsultaController::class, 'ejercicio8']);

// http://localhost:8000/api/ejercicio9
Route::get('/ejercicio9',[ConsultaController::class, 'ejercicio9']);

// http://localhost:8000/api/ejercicio10
Route::get('/ejercicio10',[ConsultaController::class, 'ejercicio10']);
