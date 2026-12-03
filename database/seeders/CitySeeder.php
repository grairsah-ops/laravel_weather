<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::updateOrCreate(
            ['name' => 'Buenos Aires'],
            [
                'weather_url' => 'https://api.open-meteo.com/v1/forecast?latitude=-34.60&longitude=-58.38&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max,weather_code&hourly=relative_humidity_2m&forecast_days=7&timezone=America%2FArgentina%2FBuenos_Aires',
                'latitude' => -34.60,
                'longitude' => -58.38,
                'timezone' => 'America/Argentina/Buenos_Aires',
            ]
        );

        City::updateOrCreate(
            ['name' => 'New York'],
            [
                'weather_url' => 'https://api.open-meteo.com/v1/forecast?latitude=40.7128&longitude=-74.0060&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max,weather_code&hourly=relative_humidity_2m&forecast_days=7&timezone=America%2FNew_York',
                'latitude' => 40.71,
                'longitude' => -74.01,
                'timezone' => 'America/New_York',
                'weather_gov_url' => 'https://forecast.weather.gov/MapClick.php?lat=40.7128&lon=-74.0060',
                'precipitation_url' => 'https://www.stormstation247.com/weather/ny/station/dcp/nyc',
            ]
        );

        City::updateOrCreate(
            ['name' => 'Lisbon'],
            [
                'weather_url' => 'https://api.open-meteo.com/v1/forecast?latitude=38.7223&longitude=-9.1393&daily=temperature_2m_max,temperature_2m_min,precipitation_sum,wind_speed_10m_max,weather_code&hourly=relative_humidity_2m&timezone=Europe%2FLisbon&forecast_days=7',
                'latitude' => 38.7223,
                'longitude' => -9.1393,
                'timezone' => 'Europe/Lisbon',
            ]
        );

    }
}
