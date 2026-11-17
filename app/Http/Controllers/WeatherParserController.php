<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Weather;
use App\Services\WeatherGovParser;
use App\Services\WeatherParser;

class WeatherParserController extends Controller
{
    private WeatherParser $weatherParser;

    private WeatherGovParser $weatherGovParser;

    public function __construct(WeatherGovParser $weatherGovParser, WeatherParser $weatherParser)
    {
        $this->weatherParser = $weatherParser;
        $this->weatherGovParser = $weatherGovParser;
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

        $data = $this->weatherGovParser->getParseData($weatherGovUrl, $precipitationUrl);

        return $data;
    }
}
