<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Services\WeatherParser;
use App\Models\City;

#[Signature('weather:parse')]
#[Description('Parse weather data for cities')]
class ParseWeather extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(WeatherParser $weatherParser): void
    {
        $cities = City::all();
        foreach ($cities as $city) {
            $url = $city->weather_url;
            $html = $weatherParser->getHtml($url);

            $this->info("City: {$city->name}");
            $this->info(substr($html, 0, 500));
        }
    }
}
