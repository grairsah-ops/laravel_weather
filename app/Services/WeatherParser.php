<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class WeatherParser
{
    public function getWeatherData(string $url, string $timezone): array
    {
        if (! in_array($timezone, timezone_identifiers_list(), true)) {
            throw new RuntimeException("Invalid city timezone: {$timezone}");
        }

        $startDate = CarbonImmutable::now($timezone)->toDateString();
        $expectedDates = collect(range(0, 6))
            ->map(fn (int $offset) => CarbonImmutable::parse($startDate, $timezone)->addDays($offset)->toDateString())
            ->all();

        $requestUrl = $this->urlForForecast($url, $timezone, $startDate, end($expectedDates));
        $response = Http::timeout(15)->get($requestUrl)->throw();
        $data = $response->json();

        if (! is_array($data) || ! is_array($data['daily'] ?? null) || ! is_array($data['hourly'] ?? null)) {
            throw new RuntimeException('Invalid weather API response');
        }

        $dailyFields = [
            'time',
            'temperature_2m_max',
            'temperature_2m_min',
            'precipitation_sum',
            'wind_speed_10m_max',
            'weather_code',
        ];

        foreach ($dailyFields as $field) {
            if (! isset($data['daily'][$field]) || ! is_array($data['daily'][$field])) {
                throw new RuntimeException("Daily weather field {$field} is missing or invalid");
            }
        }

        foreach (array_slice($dailyFields, 1) as $field) {
            if (count($data['daily'][$field]) !== count($data['daily']['time'])) {
                throw new RuntimeException('Daily arrays have different lengths');
            }
        }

        if ($data['daily']['time'] !== $expectedDates) {
            throw new RuntimeException('Weather API did not return the expected seven local forecast dates: expected ['.implode(', ', $expectedDates).'], received ['.implode(', ', $data['daily']['time']).']');
        }

        $hourlyTimes = $data['hourly']['time'] ?? null;
        $hourlyHumidity = $data['hourly']['relative_humidity_2m'] ?? null;

        if (! is_array($hourlyTimes) || ! is_array($hourlyHumidity) || count($hourlyTimes) !== count($hourlyHumidity)) {
            throw new RuntimeException('Hourly humidity data is missing or incomplete');
        }

        $humidityByDate = array_fill_keys($expectedDates, []);

        foreach ($hourlyTimes as $index => $time) {
            $humidity = $hourlyHumidity[$index];

            if (! is_string($time) || ! is_numeric($humidity) || ! is_finite((float) $humidity) || $humidity < 0 || $humidity > 100) {
                throw new RuntimeException('Hourly humidity data contains invalid values');
            }

            try {
                $date = CarbonImmutable::parse($time, $timezone)->setTimezone($timezone)->toDateString();
            } catch (\Throwable $exception) {
                throw new RuntimeException('Hourly weather contains an invalid timestamp', previous: $exception);
            }

            if (array_key_exists($date, $humidityByDate)) {
                $humidityByDate[$date][] = (float) $humidity;
            }
        }

        foreach ($expectedDates as $date) {
            $localMidnight = CarbonImmutable::parse($date.' 00:00', $timezone);
            $nextMidnight = $localMidnight->addDay();
            $expectedHours = intdiv($nextMidnight->getTimestamp() - $localMidnight->getTimestamp(), 3600);

            if (count($humidityByDate[$date]) !== $expectedHours) {
                throw new RuntimeException("Hourly humidity data is incomplete for {$date}");
            }
        }

        $weatherData = [];

        foreach ($expectedDates as $index => $date) {
            $max = $data['daily']['temperature_2m_max'][$index];
            $min = $data['daily']['temperature_2m_min'][$index];
            $precipitation = $data['daily']['precipitation_sum'][$index];
            $windSpeed = $data['daily']['wind_speed_10m_max'][$index];
            $weatherCode = $data['daily']['weather_code'][$index];

            if (! $this->isFiniteNumber($max) || ! $this->isFiniteNumber($min) || $min > $max || ! $this->isFiniteNumber($precipitation) || $precipitation < 0 || ! $this->isFiniteNumber($windSpeed) || $windSpeed < 0 || ! is_numeric($weatherCode) || ! is_finite((float) $weatherCode) || (float) $weatherCode !== (float) (int) $weatherCode || $weatherCode < 0) {
                throw new RuntimeException("Daily weather data contains invalid values for {$date}");
            }

            $weatherData[] = [
                'date' => $date,
                'temperature_max' => (float) $max,
                'temperature_min' => (float) $min,
                'temperature' => ((float) $max + (float) $min) / 2,
                'precipitation' => (float) $precipitation,
                'wind_speed' => (float) $windSpeed / 3.6,
                'weather_code' => (int) $weatherCode,
                'humidity' => array_sum($humidityByDate[$date]) / count($humidityByDate[$date]),
            ];
        }

        return $weatherData;
    }

    private function urlForForecast(string $url, string $timezone, string $startDate, string $endDate): string
    {
        $parts = parse_url($url);

        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'], $parts['path'])) {
            throw new RuntimeException('Invalid Open-Meteo URL');
        }

        parse_str($parts['query'] ?? '', $query);
        unset($query['forecast_days']);
        $query['timezone'] = $timezone;
        $query['start_date'] = $startDate;
        $query['end_date'] = $endDate;

        $baseUrl = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '').$parts['path'];

        return $baseUrl.'?'.http_build_query($query);
    }

    private function isFiniteNumber(mixed $value): bool
    {
        return is_numeric($value) && is_finite((float) $value);
    }
}
