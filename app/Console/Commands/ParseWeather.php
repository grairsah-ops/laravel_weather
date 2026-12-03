<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Weather;
use App\Services\WeatherParser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Signature('weather:parse {city_id?}')]
#[Description('Parse weather data for cities')]
class ParseWeather extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(WeatherParser $weatherParser): int
    {
        $cityId = $this->argument('city_id');

        if ($cityId) {
            $cities = City::where('id', $cityId)->get();
        } else {
            $cities = City::all();
        }

        $failed = false;

        foreach ($cities as $city) {
            try {
                $data = $weatherParser->getWeatherData($city->weather_url, $city->timezone ?: config('app.timezone'));

                Weather::updateForecast($data, $city->id);

                $this->info("Forecast updated: {$city->name}");
            } catch (Throwable $exception) {
                $failed = true;
                $message = "Forecast update failed for {$city->name} (ID {$city->id}): {$exception->getMessage()}";

                Log::error($message, ['exception' => $exception]);
                $this->error($message);
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
