<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApprocheTherapeutiqueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/approche-therapeutique', [ApprocheTherapeutiqueController::class, 'show'])->name('approche_therapeutique');
