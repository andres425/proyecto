<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfessorController;

// REPARADO: Sin duplicaciones de funciones de ruta
Route::get('/', function () { 
    return redirect()->route('login'); 
});

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Módulos Core e Inteligencia Artificial
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/ia', [DashboardController::class, 'iaModule'])->name('dashboard.ia');
Route::post('/preguntar-ia', [DashboardController::class, 'preguntarIA'])->name('ia.preguntar');

// Aprende Jugando - Juegos Educativos
Route::get('/aprende-jugando', [DashboardController::class, 'games'])->name('games.index');
Route::get('/aprende-jugando/quiz', [DashboardController::class, 'games'])->name('games.quiz');
Route::get('/aprende-jugando/word-search', [DashboardController::class, 'games'])->name('games.wordSearch');
Route::get('/aprende-jugando/matching', [DashboardController::class, 'games'])->name('games.matching');
Route::get('/aprende-jugando/math-challenge', [DashboardController::class, 'games'])->name('games.mathChallenge');

// Envíos del Profesor y Estudiante
Route::post('/profesor/publicar', [ProfessorController::class, 'publicar'])->name('profesor.publicar');
Route::post('/estudiante/responder', [DashboardController::class, 'responderEjercicio'])->name('estudiante.responder');