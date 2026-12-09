<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/home', [HomeController::class, 'index']);
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

Route::resource('playlists', PlaylistController::class);

Route::middleware(IsAdmin::class)->group(function () {
    Route::prefix('tracks')->group(function () {
        Route::get('/', [TrackController::class, 'index'])->name('tracks.index');
        Route::get('/create', [TrackController::class, 'create'])->name('tracks.create');
        Route::post('/', [TrackController::class, 'store'])->name('tracks.store');
        Route::get('/{track:uuid}/edit', [TrackController::class, 'edit'])->name('tracks.edit');
        Route::put('/{track:uuid}', [TrackController::class, 'update'])->name('tracks.update');
        Route::delete('/{track:uuid}', [TrackController::class, 'destroy'])->name('tracks.destroy');
    });
});
