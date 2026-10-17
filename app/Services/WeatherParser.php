<?php

namespace App\Services;

class WeatherParser
{
    public function getHtml($url)
    {
        $context = stream_context_create([
            'http' => [
                'header' => "Cache-Control: no-cache\r\nPragma: no-cache\r\n",
            ],
        ]);

        $html = file_get_contents($url, false, $context);

        if ($html === false) {
            throw new \RuntimeException('Failed to download weather page.');
        }

        return $html;
    }

    public function getWeatherData(string $url): array
    {
        $json = file_get_contents($url);

        if ($json === false) {
            throw new \RuntimeException('Failed to download weather data');
        }

        $data = json_decode($json, true);

        if (!is_array($data) || !isset($data['current'])) {
            throw new \RuntimeException('Invalid weather Api response');
        }

        $current = $data['current'];

        return [
            'time' => $current['time'],
            'temperature' => $current['temperature_2m'],
            'humidity' => $current['relative_humidity_2m'],
            'precipitation' => $current['precipitation'],
            'wind_speed' => $current['wind_speed_10m'],
            'condition' => $current['weather_code'],
        ];
    }

    public function parseHtml($html)
    {
        $dom = new \DOMDocument();

        @$dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);

        $temperatureElement = $xpath->query(
            '//div[contains(@class, "current-conditions-panel")]//p[@class="temperature"]'
        );

        $humidityElement = $xpath->query(
            '//table[@class="details-table"]//tr[td[contains(., "Humidity:")]]/td[2]'
        );

        $windElement = $xpath->query(
            '//table[@class="details-table"]//tr[td[contains(., "Wind:")]]/td[2]'
        );

        $precipitationElement = $xpath->query(
            '//table[@class="details-table"]//tr[td[contains(., "Precipitation:")]]/td[2]'
        );

        if (
            $temperatureElement->length === 0 ||
            $humidityElement->length === 0 ||
            $precipitationElement->length === 0 ||
            $windElement->length === 0
        ) {
            return null;
        }

        return [
            'temperature' => trim($temperatureElement->item(0)->textContent),
            'humidity' => trim($humidityElement->item(0)->textContent),
            'precipitation' => trim($precipitationElement->item(0)->textContent),
            'wind_speed' => trim($windElement->item(0)->textContent),
        ];
    }

    public function parseCondition($html)
    {
        $dom = new \DOMDocument();

        @$dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);

        $condition = $xpath->query(
            '//div[contains(@class, "current-conditions-panel")]//img[@class="weather-icon"]'
        );

        if ($condition->length === 0) {
            return null;
        }

        $alt = $condition->item(0)->getAttribute('alt');

        return preg_replace('/ weather in .+$/', '', $alt);
    }

    public function parseDateAndPeriod(): array
    {
        $now = now();
        $hour = $now->hour;

        if ($hour < 6) {
            $period = 'Night';
        } elseif ($hour < 12) {
            $period = 'Morning';
        } elseif ($hour < 18) {
            $period = 'Afternoon';
        } else {
            $period = 'Evening';
        }

        return [
            'date' => $now->toDateString(),
            'period' => $period,
        ];
    }
}
