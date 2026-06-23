<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CesarController;

// Page principale (affiche l'interface)
Route::get('/', [CesarController::class, 'index'])->name('cesar.index');

// Route pour l'encryptage (Onglet 1)
Route::post('/encrypt', [CesarController::class, 'encrypt'])->name('cesar.encrypt');

// Route pour le désencryptage (Onglet 2)
Route::post('/decrypt', [CesarController::class, 'decrypt'])->name('cesar.decrypt');
