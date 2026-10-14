<?php

namespace App\Http\Controllers;

use App\Models\City;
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

        $city = City::findOrFail($cityId);

        $url = $city->weather_url;
        $html = $this->weatherParser->getHtml($url);

        $condition = $this->weatherParser->parseCondition($html);
        $data = $this->weatherParser->parseHtml($html);

        return view('parser_result', [
            'city' => $city,
            'data' => $data,
            'condition' => $condition
        ]);

    }

}
    

