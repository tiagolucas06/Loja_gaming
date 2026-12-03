<?php

use App\Models\Produto;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;

// Página inicial
Route::get('/', function () {
    $produtoDestaque = Produto::with('categoria')
        ->inRandomOrder()
        ->first();

    return view('inicio', compact('produtoDestaque'));
})->name('inicio');


// Páginas públicas das categorias
Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');

// Gestão de categorias
Route::resource('categorias', CategoriaController::class)
    ->except(['index', 'show'])
    ->middleware(['auth', 'admin']);

// Detalhes da categoria
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
    ->name('categorias.show');


// Páginas públicas dos produtos
Route::get('/produtos', [ProdutoController::class, 'index'])
    ->name('produtos.index');

// Gestão de produtos
Route::resource('produtos', ProdutoController::class)
    ->except(['index', 'show'])
    ->middleware(['auth', 'admin']);

// Detalhes do produto
Route::get('/produtos/{produto}', [ProdutoController::class, 'show'])
    ->name('produtos.show');


// Dashboard
Route::get('/dashboard', function () {
    return redirect()->route('inicio');
})->middleware('auth')->name('dashboard');

Route::view('/contacto', 'contacto')->name('contacto');

// Autenticação Breeze
require __DIR__.'/auth.php';
