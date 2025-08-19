<?php

use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use Illuminate\Support\Facades\Route;

Route::resource('teams', TeamController::class);
Route::prefix('teams/{team}')->group(function () {
    Route::resource('players', PlayerController::class)->except(['index']);
    Route::get('players', [PlayerController::class, 'index'])->name('teams.players.index');
});