<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrailController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SosController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::resource('trails', TrailController::class);

    Route::get('/weather', [WeatherController::class, 'index'])
        ->name('weather.index');

    Route::get('/weather-test', [WeatherController::class, 'test']);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::post('/sos/simulate', [SosController::class, 'simulate'])
    ->name('sos.simulate');

   Route::get('/firebase-sos', [SosController::class, 'firebase'])
    ->name('sos.firebase');
    Route::post('/firebase-sos/{id}/resolve', [SosController::class, 'resolveFirebase'])
    ->name('sos.firebase.resolve');
});

require __DIR__.'/auth.php';