<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::location("/dashboard");
});

Route::get('/dashboard', function() {
  return Inertia::render('Dashboard');
})->name("dashboard");

Route::get('/cronometro', function () {
    return Inertia::render('Cronometro');
})->name("cronometro");

use App\Http\Controllers\ProyectosController;

Route::resource('proyectos', ProyectosController::class)->only(['index', 'store', 'update', 'destroy']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
