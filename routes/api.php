<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientRequestController;
use App\Http\Controllers\DriverPositionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// GET-> Obtener
// POST-> Crear
// PUT/PATCH -> Actualizar
// DELETE-> Eliminar

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

Route::middleware(['jwt.auth'])->group(function () {
    Route::get('/users/{id}', [UserController::class, 'findById']);
    Route::put('/users/{id}', [UserController::class, 'update'])->name('update');

    Route::post('/drivers-position', [DriverPositionController::class, 'create'])->name('create');
    Route::get('/drivers-position/{id_driver}', [DriverPositionController::class, 'getDriverPosition'])->name('getDriverPosition');
    Route::get('/drivers-position/{lat}/{lng}', [DriverPositionController::class, 'getNearByDrivers'])->name('getNearByDrivers');
    Route::delete('/drivers-position/{id_driver}', [DriverPositionController::class, 'delete'])->name('delete');

    Route::get('/client-request/{originLat}/{originLng}/{destinationLat}/{destinationLng}',
    [ClientRequestController::class, 'getTimeAndDistance'])->name('getTimeAndDistance');
});

// Route::post('/users', [UserController::class, 'create']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
