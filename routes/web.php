<?php

use App\Http\Controllers\FilmController;

Route::get('/films', [FilmController::class, 'index']);        // List + form edit
Route::post('/films', [FilmController::class, 'store']);       // Tambah film
Route::put('/films/{id}', [FilmController::class, 'update']);  // Update film
Route::delete('/films/{id}', [FilmController::class, 'destroy']); // Hapus film




