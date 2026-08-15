<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BienController;
use App\Http\Controllers\Api\VisiteController;
use App\Http\Controllers\Api\FavoriController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════
//  ROUTES PUBLIQUES (sans connexion)
// ══════════════════════════════════════════
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/biens',       [BienController::class, 'index']);
Route::get('/biens/{id}',  [BienController::class, 'show']);

// ══════════════════════════════════════════
//  ROUTES PROTÉGÉES (avec token Sanctum)
// ══════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Visites client
    Route::get('/client/visites',         [VisiteController::class, 'index']);
    Route::post('/client/visites',        [VisiteController::class, 'store']);
    Route::delete('/client/visites/{id}', [VisiteController::class, 'destroy']);

    // Favoris client
    Route::get('/client/favoris',        [FavoriController::class, 'index']);
    Route::post('/client/favoris/{id}',  [FavoriController::class, 'toggle']);
});
