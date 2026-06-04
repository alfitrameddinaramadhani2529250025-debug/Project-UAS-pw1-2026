<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

// ----------------------------------------------------------------
//  Web Routes
// ----------------------------------------------------------------

// Root & Lobby
Route::get('/', [GameController::class, 'lobby'])->name('lobby');
Route::get('/lobby', [GameController::class, 'lobby'])->name('lobby.page');

// Difficulty selection — wajib dilewati sebelum masuk game
Route::get('/difficulty', fn() => view('difficulty'))->name('difficulty');

// Game — hanya bisa diakses dengan parameter difficulty
// Jika tidak ada difficulty, redirect ke halaman difficulty
Route::get('/game', function (\Illuminate\Http\Request $request) {
    if (!$request->has('difficulty') || !in_array($request->difficulty, ['easy', 'medium', 'hard'])) {
        return redirect()->route('difficulty');
    }
    return app(\App\Http\Controllers\GameController::class)->game($request);
})->name('game');

// Leaderboard
Route::get('/leaderboard', [GameController::class, 'leaderboard'])->name('leaderboard');

// ----------------------------------------------------------------
//  API Routes
// ----------------------------------------------------------------

Route::prefix('api')->group(function () {
    Route::post('/scores',     [GameController::class, 'store'])->name('score.submit');
    Route::get('/leaderboard', [GameController::class, 'leaderboardApi'])->name('api.leaderboard');
});