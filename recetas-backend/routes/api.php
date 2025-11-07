<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RecetasController;
use App\Http\Controllers\RecetasGuardadasController;

// 🔓 Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// 🔐 Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn(Request $request) => $request->user());


    //Home 
    Route::get('/home', [RecetasController::class, 'home']);


    // Recetas
    Route::post('/recetas', [RecetasController::class, 'store']);
    Route::get('/recetas', [RecetasController::class, 'index']);
    Route::get('/recetas/seguras', [RecetasController::class, 'filtradasPorAlergia']);
    Route::put('/recetas/{id}', [RecetasController::class, 'update']);
    Route::delete('/recetas/{id}', [RecetasController::class, 'destroy']);
    Route::get('/recetas/mis-recetas', [RecetasController::class, 'misRecetas']);
    Route::post('/recetas/recomendadas', [RecetasController::class, 'recomendadas']);
    Route::get('/recetas/buscar', [RecetasController::class, 'buscarPorIngredientes']); // pública, o protégela si lo prefieres
    Route::get('/recetas/populares', [RecetasController::class, 'populares']);
    Route::get('/recetas/sugeridas', [RecetasController::class, 'sugeridas']);




    // Favoritos
    Route::post('/recetas/{id}/guardar', [RecetasGuardadasController::class, 'guardar']);
    Route::get('/recetas/favoritas', [RecetasGuardadasController::class, 'favoritas']);
});
