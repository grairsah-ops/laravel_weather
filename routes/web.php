<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\WeatherParserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WeatherController::class, 'index']);
Route::get('/weather/{id}', [WeatherController::class, 'show']);
Route::get('/weather/{id}/{date}', [WeatherController::class, 'showDate']);
Route::get('/admin/auth/form', [AdminAuthController::class, 'form']);
Route::post('/admin/auth', [AdminAuthController::class, 'login'])->name('admin.auth.login');
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('admin')
    ->name('admin.index');

Route::post('/admin/weather/parser', [WeatherParserController::class, 'run'])
    ->middleware('admin');
Route::post('/admin/weather/gov-parser', [WeatherParserController::class, 'runWeatherGovParser'])
    ->middleware('admin');
Route::get('/showGovParserResult/{id}', [WeatherController::class, 'showGovResult'])->name('weather.gov.result');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('admin');
Route::get('/admin/weather/{id}/edit', [AdminController::class, 'edit'])
    ->middleware('admin');
Route::put('/admin/weather/{id}', [AdminController::class, 'update'])
    ->middleware('admin');
Route::get('/admin/add_city', [AdminController::class, 'addCityForm'])
    ->middleware('admin');
Route::post('/admin/add_city', [AdminController::class, 'addCity'])
    ->middleware('admin');
