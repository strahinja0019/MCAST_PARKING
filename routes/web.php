<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingZoneController;
use App\Http\Controllers\ParkingSpotController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ReservationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
Route::get('/drivers/create', [DriverController::class, 'create'])->name('drivers.create');
Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
Route::get('/drivers/{id}/edit', [DriverController::class, 'edit'])->name('drivers.edit');
Route::put('/drivers/{id}', [DriverController::class, 'update'])->name('drivers.update');
Route::delete('/drivers/{id}', [DriverController::class, 'destroy'])->name('drivers.destroy');

Route::get('/parking-zones', [ParkingZoneController::class, 'index'])->name('parking-zones.index');
Route::get('/parking-zones/{id}', [ParkingZoneController::class, 'show'])->name('parking-zones.show');
Route::get('/parking-zones/create', [ParkingZoneController::class, 'create'])->name('parking-zones.create');
Route::post('/parking-zones', [ParkingZoneController::class, 'store'])->name('parking-zones.store');
Route::get('/parking-zones/{id}/edit', [ParkingZoneController::class, 'edit'])->name('parking-zones.edit');
Route::put('/parking-zones/{id}', [ParkingZoneController::class, 'update'])->name('parking-zones.update');
Route::delete('/parking-zones/{id}', [ParkingZoneController::class, 'destroy'])->name('parking-zones.destroy');

Route::get('/parking-spots/{id}/edit', [ParkingSpotController::class, 'edit'])->name('parking-spots.edit');
Route::put('/parking-spots/{id}', [ParkingSpotController::class, 'update'])->name('parking-spots.update');

Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('/parking-spots/{id}/book', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/parking-spots/{id}/book', [ReservationController::class, 'store'])->name('reservations.store');
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
