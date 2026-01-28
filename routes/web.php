<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TripController;
use App\Http\Controllers\StationController;
use Inertia\Inertia;

/* -------------------- STATION ROUTES -------------------- */

Route::get('stations', [StationController::class, 'display'])
    ->name('stations.index');

Route::get('stations/most_arrived', [StationController::class, 'mostArrived'])
    ->name('stations.most_arrived');

Route::get('stations/most_departed', [StationController::class, 'mostDeparted'])
    ->name('stations.most_departed');

Route::get('stations/most_departed_to_other', [StationController::class, 'mostDeparturesToOtherStation'])
    ->name('stations.most_departed_to_other');

Route::get('stations/most_connected', [StationController::class, 'mostConnected'])
    ->name('stations.most_connected');

/* -------------------- TRIP ROUTES -------------------- */
Route::get('trips', [TripController::class, 'display'])
    ->name('trips.index');

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
