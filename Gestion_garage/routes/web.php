<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculesController;
use App\Http\Controllers\TechniciensController;
use App\Http\Controllers\ReparationsController;

use App\Models\Reparations;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// // CRUD complet pour chaque entité
// Route::resource('vehicules', VehiculesController::class);
// Route::resource('techniciens', TechniciensController::class);
// Route::resource('reparations', ReparationsController::class);
