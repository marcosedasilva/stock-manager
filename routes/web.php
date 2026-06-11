<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

// Redireciona a rota raiz para o estoque (se logado) ou login (se deslogado)
Route::get('/', function () {
    return redirect()->route('stock.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Rota padrão exigida pelo Laravel Breeze
    Route::get('/dashboard', [StockController::class, 'index'])->name('dashboard');
    
    // Rota que criamos e que é usada pelas nossas Views
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    
    // Rotas para Entrada
    Route::get('/stock/in', [StockController::class, 'createIn'])->name('stock.in.create');
    Route::post('/stock/in', [StockController::class, 'storeIn'])->name('stock.in.store');

    // Rotas para Saída
    Route::get('/stock/out', [StockController::class, 'createOut'])->name('stock.out.create');
    Route::post('/stock/out', [StockController::class, 'storeOut'])->name('stock.out.store');

    // Histórico de Movimentações
    Route::get('/stock/history', [StockController::class, 'history'])->name('stock.history');

    // Rotas padrão do Perfil do Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/stock/items/{item}/edit', [StockController::class, 'editItem'])->name('stock.item.edit');
    Route::put('/stock/items/{item}', [StockController::class, 'updateItem'])->name('stock.item.update');
    
    Route::get('/stock/export-csv', [StockController::class, 'exportCsv'])->name('stock.export.csv');
});

require __DIR__.'/auth.php';