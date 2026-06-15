<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdcutController;

Route::get('/prodcuts', [ProdcutController::class, 'index'])->name('prodcuts.index');
Route::get('/prodcuts/create', [ProdcutController::class, 'create'])->name('prodcuts.create');
Route::post('/prodcuts/create', [ProdcutController::class, 'store'])->name('prodcuts.store');