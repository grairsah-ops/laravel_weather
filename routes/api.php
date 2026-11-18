<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WeatherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
