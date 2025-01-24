<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PolaznikController;
use App\Http\Controllers\ZaposlenikController;
use App\Http\Controllers\UpisController;
use App\Http\Controllers\UplataController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\RazredController;
use App\Http\Controllers\HolidayController;




use Illuminate\Support\Facades\Route;



// Početna stranica (welcome)
Route::get('/', function () {
    return redirect('/login');
});

// Dashboard stranica (za korisnike koji su logirani)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/holidays', [HolidayController::class, 'getHolidays']);
Route::post('/razredi', [RazredController::class, 'store'])->name('razredi.store');





// Rute za Razred
Route::middleware('auth')->group(function () {
    Route::get('/razredi', [RazredController::class, 'index'])->name('razredi.index');
    Route::get('/razredi/create', [RazredController::class, 'create'])->name('razredi.create');
    Route::post('/razredi', [RazredController::class, 'store'])->name('razredi.store');
    Route::get('/razredi/{id}', [RazredController::class, 'show'])->name('razredi.show');
    Route::get('/razredi/{id}/edit', [RazredController::class, 'edit'])->name('razredi.edit');
    Route::patch('/razredi/{id}', [RazredController::class, 'update'])->name('razredi.update');
    Route::delete('/razredi/{id}', [RazredController::class, 'destroy'])->name('razredi.destroy');
    Route::get('/prati', [RazredController::class, 'prati'])->name('prati');


});
// Rute za Polaznike
Route::middleware('auth')->group(function () {
    Route::get('/polaznici', [PolaznikController::class, 'index'])->name('polaznici.index');
    Route::get('/polaznici/create', [PolaznikController::class, 'create'])->name('polaznici.create');
    Route::post('/polaznici', [PolaznikController::class, 'store'])->name('polaznici.store');
    Route::get('/polaznici/{id}', [PolaznikController::class, 'show'])->name('polaznici.show');
    Route::get('/polaznici/{id}/edit', [PolaznikController::class, 'edit'])->name('polaznici.edit');
    Route::patch('/polaznici/{id}', [PolaznikController::class, 'update'])->name('polaznici.update');
    Route::delete('/polaznici/{id}', [PolaznikController::class, 'destroy'])->name('polaznici.destroy');


});

// Rute za Zaposlenik
Route::middleware('auth')->group(function () {
    Route::get('/zaposlenici', [ZaposlenikController::class, 'index'])->name('zaposlenici.index');
    Route::get('/zaposlenici/create', [ZaposlenikController::class, 'create'])->name('zaposlenici.create');
    Route::post('/zaposlenici', [ZaposlenikController::class, 'store'])->name('zaposlenici.store');
    Route::get('/zaposlenici/{id}', [ZaposlenikController::class, 'show'])->name('zaposlenici.show');
    Route::get('/zaposlenici/{id}/edit', [ZaposlenikController::class, 'edit'])->name('zaposlenici.edit');
    Route::patch('/zaposlenici/{id}', [ZaposlenikController::class, 'update'])->name('zaposlenici.update');
    Route::delete('/zaposlenici/{id}', [ZaposlenikController::class, 'destroy'])->name('zaposlenici.destroy');
});

// Rute za Upis
Route::middleware('auth')->group(function () {
    Route::get('/upis', [UpisController::class, 'index'])->name('upis.index');
    Route::get('/upis/create', [UpisController::class, 'create'])->name('upis.create');
    Route::post('/upis', [UpisController::class, 'store'])->name('upis.store');
    Route::get('/upis/{id}', [UpisController::class, 'show'])->name('upis.show');
    Route::get('/upis/{id}/edit', [UpisController::class, 'edit'])->name('upis.edit');
    Route::patch('/upis/{id}', [UpisController::class, 'update'])->name('upis.update');
    Route::delete('/upis/{id}', [UpisController::class, 'destroy'])->name('upis.destroy');
});

// Rute za Grupe
Route::middleware('auth')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::patch('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');

});

// Rute za Uplate
Route::middleware('auth')->group(function () {
    Route::get('/uplate', [UplataController::class, 'index'])->name('uplate.index');
    Route::get('/uplate/create', [UplataController::class, 'create'])->name('uplate.create');
    Route::post('/uplate', [UplataController::class, 'store'])->name('uplate.store');
    Route::get('/uplate/{id}', [UplataController::class, 'show'])->name('uplate.show');
    Route::get('/uplate/{id}/edit', [UplataController::class, 'edit'])->name('uplate.edit');
    Route::patch('/uplate/{id}', [UplataController::class, 'update'])->name('uplate.update');
    Route::delete('/uplate/{id}', [UplataController::class, 'destroy'])->name('uplate.destroy');
});

// Profil korisnika (za uređivanje)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth rute (login, register)
require __DIR__.'/auth.php';
