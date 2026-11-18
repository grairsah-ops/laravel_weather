<?php

namespace App\Services;

class WeatherDataService
{
    protected WeatherGovParser $weatherGovParser;

    public function __construct(WeatherGovParser $weatherGovParser)
    {
        $this->weatherGovParser = $weatherGovParser;
    }

    public function reformData(string $weatherGovUrl, string $precipitationUrl)
    {
        $dataForReform = $this->weatherGovParser->getParseData($weatherGovUrl, $precipitationUrl);

        $temperature = round((($dataForReform['temperature'] - 32) * 5 / 9), 2);
        $temperatureUnit = 'C';
        $windSpeed = round($dataForReform['wind_speed'] * 0.44704, 2);
        $windGust = round($dataForReform['wind_gust'] * 0.44704, 2);
        $precipitation = round($dataForReform['precipitation'], 2);
        $humidity = $dataForReform['humidity'];
        $condition = $dataForReform['condition'];

        $weatherData = [
            'temperature' => $temperature,
            'temperature_unit' => $temperatureUnit,
            'wind_speed' => $windSpeed,
            'wind_gust' => $windGust,
            'precipitation' => $precipitation,
            'humidity' => $humidity,
            'condition' => $condition,
        ];

        return $weatherData;

    }
}
