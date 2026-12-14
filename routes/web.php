<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ApprocheTherapeutiqueController;
use App\Http\Controllers\InfosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/approche-therapeutique', [ApprocheTherapeutiqueController::class, 'show'])->name('approche_therapeutique');
Route::get('/infos', [InfosController::class, 'show'])->name('infos');
