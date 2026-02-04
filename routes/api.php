<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProdutoController;
use App\Http\Controllers\Api\VendaController;
use App\Http\Controllers\Api\DespesaController;

// Rotas de autenticação
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('me', [AuthController::class, 'me'])->middleware('auth:sanctum');
Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:sanctum');

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Rotas de clientes
    Route::apiResource('clientes', ClienteController::class);
    
    // Rotas de produtos
    Route::apiResource('produtos', ProdutoController::class);
    Route::put('produtos/{id}/estoque', [ProdutoController::class, 'atualizarEstoque']);
    Route::get('produtos/estoque-baixo/{limite?}', [ProdutoController::class, 'estoqueBaixo']);
    
    // Rotas de vendas
    Route::apiResource('vendas', VendaController::class);
    Route::get('vendas/total-por-mes/{mes?}/{ano?}', [VendaController::class, 'totalPorMes']);
    
    // Rotas de despesas
    Route::apiResource('despesas', DespesaController::class);
    Route::get('despesas/total-por-mes/{mes?}/{ano?}', [DespesaController::class, 'totalPorMes']);
});