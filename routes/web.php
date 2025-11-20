<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NBAController;

// Nivel 1
Route::get('/', [NBAController::class, 'index'])->name('nba.index');

// Nivel 2
Route::get('/team/{id}', [NBAController::class, 'showTeam'])->name('nba.team');

// Nivel 3
Route::get('/player/{id}', [NBAController::class, 'showPlayer'])->name('nba.player');