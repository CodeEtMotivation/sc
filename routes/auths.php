<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use Illuminate\Support\Facades\Route;

// Routes pour l'authentification des invités (non connectés)
Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');

    // Connexion
    Route::get('login', [SessionController::class, 'create'])->name('login');
    Route::post('login', [SessionController::class, 'store'])->name('login.store');
});

Route::get('register', [RegisterController::class, 'create'])->name('register');
Route::post('register', [RegisterController::class, 'store'])->name('register.store');

// Routes pour les utilisateurs connectés
Route::middleware('auth')->group(function () {
    // Déconnexion
    Route::post('logout', [SessionController::class, 'destroy'])->name('logout');

    // Tableau de bord (exemple de page protégée)
    Route::get('/dashboard', function () {
        return view('Pages.Dashboard'); // Nous allons créer cette vue simple
    })->name('dashboard');
});