<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        $html = $this->weatherParser->getHtml(city->weather_url);

        return $html;
    }
    
}
