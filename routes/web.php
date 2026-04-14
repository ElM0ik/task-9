<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'inicio'])->name('inicio');
Route::get('/menu', [MenuController::class, 'menu'])->name('menu');
Route::get('/promociones', [MenuController::class, 'promociones'])->name('promociones');
Route::get('/pedido', [MenuController::class, 'pedido'])->name('pedido');