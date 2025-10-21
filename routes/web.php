<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/articoli', [BlogController::class, 'articoli'])->name('articoli');
Route::get('/articoli/{id}', [BlogController::class, 'articolo'])->name('articolo');
Route::get('/contatti', [BlogController::class, 'contatti'])->name('contatti');