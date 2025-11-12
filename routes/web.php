<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Rotas para Salas
Route::resource('salas', SalaController::class)->middleware(['auth']);

// Rotas para Reservas
Route::resource('reservas', ReservaController::class)->middleware(['auth']);

// Rotas para Gerenciar Usuários/Professores (apenas admin)
Route::resource('users', UserController::class)->middleware(['auth'])->except(['show']);
Route::get('users/{user}', [UserController::class, 'show'])->name('users.show')->middleware(['auth']);

// ✅ ROTAS CORRIGIDAS para disponibilidade
Route::get('/disponibilidade', [ReservaController::class, 'disponibilidade'])->middleware(['auth'])->name('disponibilidade');
Route::post('/disponibilidade', [ReservaController::class, 'disponibilidade'])->middleware(['auth'])->name('disponibilidade.post');

require __DIR__.'/auth.php';