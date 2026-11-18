<?php

namespace App\Services;

class WeatherParser
{
    public function getWeatherData(string $url): array
    {
        $json = file_get_contents($url);

        if ($json === false) {
            throw new \RuntimeException('Failed to download weather data');
        }

        $data = json_decode($json, true);

        if (
            ! is_array($data) ||
            ! isset($data['daily']) ||
            ! is_array($data['daily']) ||
            ! isset($data['hourly']) ||
            ! is_array($data['hourly'])
        ) {
            throw new \RuntimeException('Invalid weather API response');
        }

        if (! isset($data['hourly']['relative_humidity_2m'])) {
            throw new \RuntimeException('Hourly humidity data is missing');
        }

        if (! is_array($data['hourly']['relative_humidity_2m'])) {
            throw new \RuntimeException('Invalid hourly humidity data');
        }

        $length = count($data['hourly']['relative_humidity_2m']);

        if ($length % 24 !== 0) {
            throw new \RuntimeException('Invalid hourly humidity data');
        }

        if (
            ! isset($data['daily']['time']) ||
            ! is_array($data['daily']['time']) ||

            ! isset($data['daily']['temperature_2m_max']) ||
            ! is_array($data['daily']['temperature_2m_max']) ||

            ! isset($data['daily']['temperature_2m_min']) ||
            ! is_array($data['daily']['temperature_2m_min']) ||

            ! isset($data['daily']['precipitation_sum']) ||
            ! is_array($data['daily']['precipitation_sum']) ||

            ! isset($data['daily']['wind_speed_10m_max']) ||
            ! is_array($data['daily']['wind_speed_10m_max']) ||

            ! isset($data['daily']['weather_code']) ||
            ! is_array($data['daily']['weather_code'])
        ) {
            throw new \RuntimeException('Daily weather data is missing or invalid');
        }

        if (
            count($data['daily']['time']) !== count($data['daily']['temperature_2m_max']) ||
            count($data['daily']['time']) !== count($data['daily']['temperature_2m_min']) ||
            count($data['daily']['time']) !== count($data['daily']['precipitation_sum']) ||
            count($data['daily']['time']) !== count($data['daily']['wind_speed_10m_max']) ||
            count($data['daily']['time']) !== count($data['daily']['weather_code'])
        ) {
            throw new \RuntimeException('Daily arrays have different lengths');
        }

        if (
            count($data['daily']['time']) !== 7 ||
            count($data['hourly']['relative_humidity_2m']) !== 168
        ) {
            throw new \RuntimeException('Invalid forecast data');
        }

        $weatherData = [];

        foreach ($data['daily']['time'] as $index => $date) {
            $temperatureMax = $data['daily']['temperature_2m_max'][$index];
            $temperatureMin = $data['daily']['temperature_2m_min'][$index];
            $temperature = ($temperatureMax + $temperatureMin) / 2;
            $precipitation = $data['daily']['precipitation_sum'][$index];
            $windSpeed = $data['daily']['wind_speed_10m_max'][$index] / 3.6;
            $weatherCode = $data['daily']['weather_code'][$index];

            $start = $index * 24;

            $dailyHumidity = array_slice(
                $data['hourly']['relative_humidity_2m'],
                $start,
                24
            );

            $humidity = array_sum($dailyHumidity) / 24;

            $weatherData[] = [
                'date' => $date,
                'temperature_max' => $temperatureMax,
                'temperature_min' => $temperatureMin,
                'temperature' => $temperature,
                'precipitation' => $precipitation,
                'wind_speed' => $windSpeed,
                'weather_code' => $weatherCode,
                'humidity' => $humidity,
            ];
        }

        return $weatherData;
    }
}
