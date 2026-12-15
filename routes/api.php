<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProdutoApiController;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rota pública para obter o Token
Route::post('/login', [AuthApiController::class, 'login']);

// Rotas protegidas por Bearer Token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // CRUD completo de Produtos em JSON
    Route::apiResource('produtos', ProdutoApiController::class);

    // Listagem rápida de Categorias para popular selects em front-ends externos
    Route::get('/categorias', function () {
        return response()->json([
            'data' => Categoria::select('id', 'nome')->orderBy('nome')->get()
        ]);
    });
});