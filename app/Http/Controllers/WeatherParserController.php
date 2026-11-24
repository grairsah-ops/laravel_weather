<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CurrentWeather;
use App\Models\Weather;
use App\Services\WeatherDataService;
use App\Services\WeatherParser;

class WeatherParserController extends Controller
{
    private WeatherParser $weatherParser;

    private WeatherDataService $weatherDataService;

    public function __construct(WeatherParser $weatherParser, WeatherDataService $weatherDataService)
    {
        $this->weatherParser = $weatherParser;
        $this->weatherDataService = $weatherDataService;
    }

    public function run()
    {
        $cityId = request()->input('city_id');
        $cityId = (int) $cityId;

        $city = City::findOrFail($cityId);

        $url = $city->weather_url;

        $data = $this->weatherParser->getWeatherData($url);

        if (empty($data)) {
            abort(500, 'Failed to parse weather data.');
        }

        $dates = array_column($data, 'date');
        Weather::deleteOldForecast($cityId, $dates);

        foreach ($data as $dayData) {
            Weather::store(
                $dayData,
                $cityId
            );
        }

        return view('admin.parser_result', [
            'city' => $city,
            'data' => $data,
        ]);
    }

    public function runWeatherGovParser()
    {
        $cityId = request()->input('city_id');
        $cityId = (int) $cityId;
        $city = City::findOrFail($cityId);
        $weatherGovUrl = $city->weather_gov_url;
        $precipitationUrl = $city->precipitation_url;

        $weatherData = $this->weatherDataService->reformData($weatherGovUrl, $precipitationUrl);

        CurrentWeather::updateOrCreate(
            ['city_id' => $cityId],
            [
                'temperature' => $weatherData['temperature'],
                'temperature_unit' => $weatherData['temperature_unit'],
                'humidity' => $weatherData['humidity'],
                'wind_speed' => $weatherData['wind_speed'],
                'wind_gust' => $weatherData['wind_gust'],
                'precipitation' => $weatherData['precipitation'],
                'condition' => $weatherData['condition'],
            ]

        );

        return redirect()->route('weather.gov.result', ['id' => $cityId]);
    }
}
