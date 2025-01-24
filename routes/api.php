<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RazredController;


// Rute za Razred API
Route::get('/razredi', [RazredController::class, 'index'])->name('api.razredi.index');
Route::post('/razredi', [RazredController::class, 'store'])->name('api.razredi.store');
Route::get('/razredi/{id}', [RazredController::class, 'show'])->name('api.razredi.show');
Route::put('/razredi/{id}', [RazredController::class, 'update'])->name('api.razredi.update');
Route::delete('/razredi/{id}', [RazredController::class, 'destroy'])->name('api.razredi.destroy');



