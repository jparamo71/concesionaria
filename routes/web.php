<?php

use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/vehicles', [VehiculoController::class, 'index'])->name("vehicle.index");
Route::get('/vehicle-register', [VehiculoController::class, 'create']);
Route::post('/vehicle-register', [VehiculoController::class, 'store'])->name("vehicle.register");
Route::get('/vehicle-edition/{id}', [VehiculoController::class, 'edit'])->name("vehicle.edition");
Route::put('/vehicle-update/{id}', [VehiculoController::class, 'update'])->name("vehicle.update");
Route::delete('/vehicle-remove/{id}', [VehiculoController::class, 'destroy'])->name("vehicle.remove");