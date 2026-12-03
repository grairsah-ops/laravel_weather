<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Weather;
use Carbon\CarbonImmutable;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

#[Signature('weather:check {city_id}')]
#[Description('Check seven-day weather forecast and retry if incomplete')]
class CheckWeatherForecast extends Command
{
    public function handle(): int
    {
        $cityId = (int) $this->argument('city_id');

        $city = City::find($cityId);

        if (! $city) {
            $this->error("City with ID {$cityId} not found.");

            return self::FAILURE;
        }

        $timezone = $city->timezone ?: config('app.timezone');

        // 1. Определяем сегодняшнюю дату по времени города.
        $today = CarbonImmutable::now($timezone)->startOfDay();

        // 2. Формируем семь ожидаемых дат.
        $expectedDates = collect(range(0, 6))
            ->map(fn (int $offset) => $today->addDays($offset)->toDateString())
            ->all();

        // 3. Проверяем наличие именно этих семи дат в базе.
        $actualDates = Weather::where('city_id', $city->id)
            ->whereIn('date', $expectedDates)
            ->orderBy('date')
            ->pluck('date')
            ->map(fn ($date) => (string) $date)
            ->all();

        // 4. Если все даты присутствуют, проверка завершена.
        if ($actualDates === $expectedDates) {
            $this->info("Forecast is correct: {$city->name}");

            return self::SUCCESS;
        }

        // 5. Если дат не хватает, запускаем повторный парсер.
        $this->warn("Forecast is incomplete: {$city->name}");
        $this->warn('Retrying weather parser...');

        $exitCode = Artisan::call('weather:parse', [
            'city_id' => $city->id,
        ]);

        $output = Artisan::output();

        if ($output !== '') {
            $this->line($output);
        }

        if ($exitCode !== self::SUCCESS) {
            $this->error("Retry failed: {$city->name}");

            return self::FAILURE;
        }

        // 6. Проверяем базу ещё раз.
        $actualDates = Weather::where('city_id', $city->id)
            ->whereIn('date', $expectedDates)
            ->orderBy('date')
            ->pluck('date')
            ->map(fn ($date) => (string) $date)
            ->all();

        if ($actualDates === $expectedDates) {
            $this->info("Forecast successfully repaired: {$city->name}");

            return self::SUCCESS;
        }

        $this->error("Forecast is still incomplete: {$city->name}");

        return self::FAILURE;
    }
}
