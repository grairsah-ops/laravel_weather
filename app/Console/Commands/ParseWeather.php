<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Services\WeatherParser;
use App\Models\City;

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

            $html = $weatherParser->getHtml($url);
            $description = $weatherParser->parseHtml($html);
            
            $this->info("City: {$city->name}");
            $this->info($description);
            
            
        }
    }
}