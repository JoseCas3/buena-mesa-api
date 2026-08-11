<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuItemController;

// Ruta personalizada para filtrar por categoría
Route::get('/menu-items/category/{category}', [MenuItemController::class, 'getByCategory']);

// Rutas CRUD estándar (index, store, show, update, destroy)
Route::apiResource('menu-items', MenuItemController::class);