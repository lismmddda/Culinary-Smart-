<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecetasController;
use App\Http\Controllers\RecetasGuardadasController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AdminController; // ✅ Importación correcta

// 🔓 Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔐 Rutas protegidas con JWT
Route::middleware('auth:api')->group(function () {
    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn(Request $request) => $request->user());
    Route::get('/yo', [UsuarioController::class, 'yo']); // ✅ Corregido

    // 🏠 Home
    Route::get('/home', [RecetasController::class, 'home']);

    // 🍽️ Recetas
    Route::prefix('recetas')->group(function () {
        Route::post('/', [RecetasController::class, 'store']);
        Route::get('/', [RecetasController::class, 'index']);
        Route::get('/seguras', [RecetasController::class, 'filtradasPorAlergia']);
        Route::put('/{id}', [RecetasController::class, 'update']);
        Route::delete('/{id}', [RecetasController::class, 'destroy']);
        Route::get('/mis-recetas', [RecetasController::class, 'misRecetas']);
        Route::post('/recomendadas', [RecetasController::class, 'recomendadas']);
        Route::get('/buscar', [RecetasController::class, 'buscarPorIngredientes']);
        Route::get('/populares', [RecetasController::class, 'populares']);
        Route::get('/sugeridas', [RecetasController::class, 'sugeridas']);

        // ⭐ Favoritos
        Route::post('/{id}/guardar', [RecetasGuardadasController::class, 'guardar']);
    });

    // ⭐ Favoritos (listado)
    Route::get('/recetas/favoritas', [RecetasGuardadasController::class, 'favoritas']);

    // 👤 Perfil del usuario
    Route::put('/usuarios/perfil', [UsuarioController::class, 'actualizarPerfil']);

    // 👑 Rutas de administrador
    Route::middleware('is_admin')->prefix('admin')->group(function () {
        // Users
        Route::get('/users', [AdminController::class, 'getUsers']);
        Route::post('/users', [UsuarioController::class, 'store']);
        Route::put('/users/{id}', [UsuarioController::class, 'update']);
        Route::delete('/users/{id}', [UsuarioController::class, 'destroy']);
        
        // Recipes
        Route::get('/recipes', [AdminController::class, 'getRecipes']);
        Route::delete('/recipes/{id}', [RecetasController::class, 'destroy']);
        
        // Backup routes
        Route::get('/backup/collections', [AdminController::class, 'getCollections']);
        Route::post('/backup/create', [AdminController::class, 'createBackup']);
    });
});
