<?php

use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WeatherParserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WeatherController::class, 'index']);
Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/weather/parser', [WeatherParserController::class, 'run']);

