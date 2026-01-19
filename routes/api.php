<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Autenticar para obtener token
Route::post('/login', [AuthController::class, 'login']);

// Rutas generales protegidas
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/{model}', [ApiController::class, 'index']);
    Route::post('/{model}', [ApiController::class, 'create']);
    Route::delete('/{model}/{id}', [ApiController::class, 'delete']);
});