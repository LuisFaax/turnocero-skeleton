<?php

/**
 * TurnoCero — Rutas Web
 *
 * Estructura:
 * - Guest: login y register (componentes Livewire)
 * - Auth: dashboard y módulos del negocio
 * - Pública: pantalla de turnos para TV/tablet
 *
 * Ref: https://laravel.com/docs/13.x/routing
 */

use App\Livewire\Dashboard;
use App\Livewire\Login;
use App\Livewire\Register;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ── Guest ──
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// ── Auth ──
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    /*
     * Estos módulos se construirán en el curso.
     * Por ahora redirigen al dashboard.
     * Cuando crees cada componente, reemplaza el redirect por el ::class.
     *
     * Ejemplo:
     *   Route::get('/turnos', \App\Livewire\TurnQueue::class)->name('turnos');
     */
    Route::get('/turnos', fn () => redirect()->route('dashboard'))->name('turnos');
    Route::get('/whatsapp', fn () => redirect()->route('dashboard'))->name('whatsapp');
    Route::get('/historial', fn () => redirect()->route('dashboard'))->name('historial');
    Route::get('/negocio', fn () => redirect()->route('dashboard'))->name('negocio');
    Route::get('/reportes', fn () => redirect()->route('dashboard'))->name('reportes');
    Route::get('/suscripcion', fn () => redirect()->route('dashboard'))->name('suscripcion');
    Route::get('/ajustes', fn () => redirect()->route('dashboard'))->name('ajustes');

    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});

// ── Pantalla pública (se construye en Módulo 5) ──
// Route::get('/pantalla/{business:slug}', \App\Livewire\QueueDisplay::class)->name('queue.display');

require __DIR__ . '/auth.php';
