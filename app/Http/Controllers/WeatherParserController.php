<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Weather;
use App\Services\WeatherParser;

class WeatherParserController extends Controller
{
    private WeatherParser $weatherParser;

    public function __construct(WeatherParser $weatherParser)
    {
        $this->weatherParser = $weatherParser;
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

        $condition = (string) $data['condition'];

        $datePeriod = $this->weatherParser->parseDateAndPeriod();

        $date = $datePeriod['date'];
        $period = $datePeriod['period'];

        $storedData = Weather::store(
            $data,
            $condition,
            $cityId,
            $date,
            $period
        );

        return view('parser_result', [
            'city' => $city,
            'data' => $data,
            'condition' => $condition,
        ]);
    }
}