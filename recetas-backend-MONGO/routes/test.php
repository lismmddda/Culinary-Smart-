<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Usuario;

Route::get('/test-mongo', function () {
    try {
        // Intentar hacer una consulta simple a MongoDB Atlas
        $count = Usuario::count();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Conexión exitosa a MongoDB Atlas',
            'usuarios_count' => $count,
            'database' => config('database.connections.mongodb.database'),
            'host' => config('database.connections.mongodb.host')
        ]);
        
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Error de conexión: ' . $e->getMessage()
        ], 500);
    }
});
