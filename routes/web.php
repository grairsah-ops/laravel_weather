<?php

use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WeatherParserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;


Route::get('/', [WeatherController::class, 'index']);
Route::get('/admin/auth/form', [AdminAuthController::class, 'form']);
Route::post('/admin/auth', [AdminAuthController::class, 'login'])->name('admin.auth.login');
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(AdminMiddleware::class);

Route::post('/admin/weather/parser', [WeatherParserController::class, 'run'])
    ->middleware(AdminMiddleware::class);


