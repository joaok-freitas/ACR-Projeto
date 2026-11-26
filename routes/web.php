<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\VclassController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'highlight'])->name('cars.highlight');
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/create', [CarController::class, 'create'])->middleware('auth')->name('cars.create');
Route::get('/cars/edit/{id}', [CarController::class, 'edit'])->middleware('auth')->name('cars.edit');
Route::put('/cars/update/{id}', [CarController::class, 'update'])->middleware('auth')->name('cars.update');
Route::post('/cars/store', [CarController::class, 'store'])->middleware('auth')->name('cars.store');
Route::get('/cars/{id}', [CarController::class, 'show'])->name('cars.show');
Route::delete('/cars/{id}', [CarController::class, 'destroy'])->middleware('auth')->name('cars.destroy');

Route::get('/vclass', [VclassController::class, 'index'])->middleware('auth')->name('vclass.index');
Route::get('/vclass/create', [VclassController::class, 'create'])->middleware('auth')->name('vclass.create');
Route::post('/vclass/store', [VclassController::class, 'store'])->middleware('auth')->name('vclass.store');
Route::get('/vclass/{id}/cars', [CarController::class, 'indexByVclass'])->name('vclass.cars');
Route::get('/vclass/edit/{id}', [VclassController::class, 'edit'])->middleware('auth')->name('vclass.edit');
Route::put('/vclass/update/{id}', [VclassController::class, 'update'])->middleware('auth')->name('vclass.update');
Route::delete('/vclass/{id}', [VclassController::class, 'destroy'])->middleware('auth')->name('vclass.destroy');

Route::get('/rentals', [RentalController::class, 'index'])->middleware('auth')->name('rentals.index');
Route::get('/rentals/create/{car_id}', [RentalController::class, 'create'])->middleware('auth')->name('rentals.create');
Route::post('/rentals/store/', [RentalController::class, 'store'])->middleware('auth')->name('rentals.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
