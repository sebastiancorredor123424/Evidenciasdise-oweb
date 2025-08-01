<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí se registran todas las rutas de la API.
|
*/

// Rutas públicas de usuario
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);

// Rutas protegidas para usuarios autenticados
Route::middleware('auth:sanctum')->group(function () {
    Route::get('usuarios', [UserController::class, 'index']);
    Route::post('logout', [UserController::class, 'logout']);
});

// Rutas para productos
Route::get('/productos', [ProductoController::class, 'index']);
Route::post('/productos', [ProductoController::class, 'store']);
Route::apiResource('productos', ProductoController::class);

// Rutas para categorías
Route::get('/categorias', [CategoriaController::class, 'index']);
Route::post('/categorias', [CategoriaController::class, 'store']);
