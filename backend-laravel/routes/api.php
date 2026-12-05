<?php

use App\Http\Controllers\HaulRouteController;
use App\Http\Controllers\HazardPointController;
use Illuminate\Support\Facades\Route;

// Endpoint API untuk jalur angkut (Haul Routes)
Route::get('/haul-routes', [HaulRouteController::class, 'index']);
Route::post('/haul-routes', [HaulRouteController::class, 'store']);
Route::get('/haul-routes/{id}', [HaulRouteController::class, 'show']);
Route::delete('/haul-routes/{id}', [HaulRouteController::class, 'destroy']);

// Endpoint API untuk titik bahaya (Hazard Points)
Route::post('/hazard-points', [HazardPointController::class, 'store']);
Route::patch('/hazard-points/{id}/status', [HazardPointController::class, 'updateStatus']);
Route::delete('/hazard-points/{id}', [HazardPointController::class, 'destroy']);
