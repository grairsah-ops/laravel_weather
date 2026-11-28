<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;

class WeatherGovParser
{
    public function getParseData(string $weatherGovUrl, string $precipitationUrl): array
    {
        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: LaravelWeatherApp/1.0 (weather data parser)\r\n",
                'timeout' => 15,
            ],
        ]);

        $weatherGovHtml = file_get_contents($weatherGovUrl, false, $context);

        if ($weatherGovHtml === false) {
            throw new \RuntimeException('Failed to fetch weather source');
        }

        $weatherGovDom = new DOMDocument;
        @$weatherGovDom->loadHTML($weatherGovHtml);
        $weatherGovXPath = new DOMXPath($weatherGovDom);
        $conditionElements = $weatherGovXPath->query('//li[@class="forecast-tombstone"][1]//div[@class="tombstone-container"]/p[@class="short-desc"]');
        $conditionElement = $conditionElements->item(0);

        if ($conditionElement === null) {
            throw new \RuntimeException('Data not found');
        }

        $conditionHtml = $weatherGovDom->saveHTML($conditionElement);

        $condition = trim(strip_tags(
            preg_replace('/<br\s*\/?>/i', ' ', $conditionHtml)
        ));
        $temperatureElements = $weatherGovXPath->query('//p[@class="myforecast-current-lrg"]');
        $temperatureElement = $temperatureElements->item(0);

        if ($temperatureElement === null) {
            throw new \RuntimeException('Data not found');
        }

        $temperature = $temperatureElement->textContent;

        if (! preg_match('/^([0-9]+)°([a-zA-Z]+)$/', $temperature, $temperatureMatches)) {
            throw new \RuntimeException('Failed to find data');
        }

        $humidityElements = $weatherGovXPath->query('//td[@class="text-right" and contains(., "Humidity")]/following-sibling::td');
        $humidityElement = $humidityElements->item(0);

        if ($humidityElement === null) {
            throw new \RuntimeException('Data not found');
        }

        $humidity = $humidityElement->textContent;
        $humidityValue = str_replace('%', '', $humidity);

        $windSpeedElements = $weatherGovXPath->query('//td[@class="text-right" and contains(., "Wind Speed")]/following-sibling::td');
        $windSpeedElement = $windSpeedElements->item(0);

        if ($windSpeedElement === null) {
            throw new \RuntimeException('Data not found');
        }
        $windSpeed = $windSpeedElement->textContent;
        $windSpeed = trim($windSpeed, "* \t\n\r\0\x0B");

        if ($windSpeed === 'Calm' || $windSpeed === 'NA') {
            $wind_speed = 0;
            $wind_gust = 0;
        } else {
            if (! preg_match('/[a-zA-Z]+ ([0-9]+)(?: G ([0-9]+))? mph/', $windSpeed, $windMatches)) {
                throw new \RuntimeException('Data not found');
            }

            $wind_speed = (int) $windMatches[1];
            $wind_gust = isset($windMatches[2]) ? (int) $windMatches[2] : 0;
        }

        $precipitationHtml = file_get_contents($precipitationUrl);

        if ($precipitationHtml === false) {
            throw new \RuntimeException('Failed to fetch weather source');
        }

        $precipitationDom = new DOMDocument;
        @$precipitationDom->loadHTML($precipitationHtml);

        $precipitationXPath = new DOMXPath($precipitationDom);
        $precipitationElements = $precipitationXPath->query("//div[@class='fig' and contains(., 'Precipitation today')]/dt/following-sibling::dd/b");
        $precipitationElement = $precipitationElements->item(0);

        if ($precipitationElement === null) {
            throw new \RuntimeException('Data not found');
        }

        $precipitation = $precipitationElement->textContent;

        return [
            'temperature' => (int) $temperatureMatches[1],
            'unit' => $temperatureMatches[2],
            'humidity' => (int) $humidityValue,
            'wind_speed' => $wind_speed,
            'wind_gust' => $wind_gust,
            'precipitation' => $precipitation,
            'condition' => $condition,
        ];
    }
}
