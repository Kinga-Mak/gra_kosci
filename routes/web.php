<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [GameController::class, 'askPlayerCount']);
Route::post('/set-count', [GameController::class, 'setPlayerCount']);
Route::get('/players', [GameController::class, 'enterPlayerNames']);
Route::post('/players', [GameController::class, 'storePlayers']);
Route::get('/game', [GameController::class, 'showGame']);
