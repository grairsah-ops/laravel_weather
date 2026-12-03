<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// 1. Общий парсер — 5 раз в сутки
Schedule::command('weather:parse')
    ->cron('0 3,8,13,18,23 * * *')
    ->timezone('America/Argentina/Buenos_Aires');

// 2. Buenos Aires — обновление в 00:01
Schedule::command('weather:parse 1')
    ->dailyAt('00:01')
    ->timezone('America/Argentina/Buenos_Aires');

// 3. Buenos Aires — проверка в 00:05
Schedule::command('weather:check 1')
    ->dailyAt('00:05')
    ->timezone('America/Argentina/Buenos_Aires');

// 4. New York — обновление в 00:01
Schedule::command('weather:parse 2')
    ->dailyAt('00:01')
    ->timezone('America/New_York');

// 5. New York — проверка в 00:05
Schedule::command('weather:check 2')
    ->dailyAt('00:05')
    ->timezone('America/New_York');

// 6. Lisbon — обновление в 00:01
Schedule::command('weather:parse 3')
    ->dailyAt('00:01')
    ->timezone('Europe/Lisbon');

// 7. Lisbon — проверка в 00:05
Schedule::command('weather:check 3')
    ->dailyAt('00:05')
    ->timezone('Europe/Lisbon');
