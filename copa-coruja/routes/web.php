<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimeController;
use App\Http\Controllers\CampeonatoController;
use App\Http\Controllers\JogadorController;
use App\Http\Controllers\PartidaController;

// Rotas públicas (acesso do público)
Route::get('/', function () {
    return view('pages.home');
});

Route::prefix('publico')->group(function () {
    Route::get('times', [TimeController::class, 'index'])->name('publico.times.index');
    Route::get('times/{time}', [TimeController::class, 'show'])->name('publico.times.show');

    Route::get('campeonatos', [CampeonatoController::class, 'index'])->name('publico.campeonatos.index');
    Route::get('campeonatos/{campeonato}', [CampeonatoController::class, 'show'])->name('publico.campeonatos.show');

    Route::get('partidas', [PartidaController::class, 'index'])->name('publico.partidas.index');
    Route::get('partidas/{partida}', [PartidaController::class, 'show'])->name('publico.partidas.show');
});

// Rotas do administrador
Route::prefix('admin')->group(function () {
    Route::resource('times', TimeController::class);
    Route::resource('campeonatos', CampeonatoController::class);
    Route::resource('jogadores', JogadorController::class);
    Route::resource('partidas', PartidaController::class);
});
