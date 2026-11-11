<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WeatherController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
Route::delete('/tokens/{tokenId}', [AuthController::class, 'revokeToken'])
    ->middleware('auth:sanctum');
Route::get('/tokens', [AuthController::class, 'indexTokens'])
    ->middleware('auth:sanctum');
Route::post('admin/login', [AuthController::class, 'login']);
Route::get('/weather', [WeatherController::class, 'index']);
