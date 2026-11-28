<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Weather;
use App\Services\WeatherParser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:parse {city_id?}')]
#[Description('Parse weather data for cities')]
class ParseWeather extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(WeatherParser $weatherParser): void
    {
        $cityId = $this->argument('city_id');

        if ($cityId) {
            $cities = City::where('id', $cityId)->get();
        } else {
            $cities = City::all();
        }

        foreach ($cities as $city) {
            $id = $city->id;
            $url = $city->weather_url;

            $data = $weatherParser->getWeatherData($url);

            $dates = array_column($data, 'date');
            Weather::deleteOldForecast($id, $dates);

            foreach ($data as $dayData) {

                Weather::store($dayData, $id);

                $this->info("City: {$city->name}");
                dump($dayData);

            }
        }

    }
}
