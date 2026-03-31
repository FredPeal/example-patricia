<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// patricia.com/productos  ProductoController -> index
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/crear', [ProductoController::class, 'create']);
Route::post('/productos/crear', [ProductoController::class, 'store']);

//patricia.com/productos/1/edit
Route::get('/productos/{id}/edit', [ProductoController::class, 'edit']);
Route::post('/productos/{id}/edit', [ProductoController::class, 'update']);
