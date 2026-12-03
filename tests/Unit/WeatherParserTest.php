<?php

namespace Tests\Unit;

use App\Services\WeatherParser;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class WeatherParserTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_it_returns_seven_dates_starting_at_each_citys_local_today(): void
    {
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01T01:00:00Z'));

        foreach ([
            'America/Argentina/Buenos_Aires' => '2026-11-30',
            'America/New_York' => '2026-11-30',
            'Europe/Lisbon' => '2026-12-01',
        ] as $timezone => $startDate) {
            Http::fake(function (Request $request) {
                parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

                return Http::response($this->payload($query['start_date'], $query['timezone']));
            });

            $result = app(WeatherParser::class)->getWeatherData($this->url(), $timezone);

            $this->assertCount(7, $result);
            $this->assertSame($startDate, $result[0]['date']);
            $this->assertSame(CarbonImmutable::parse($startDate, $timezone)->addDays(6)->toDateString(), $result[6]['date']);
            $this->assertSame(52.75, $result[0]['humidity']);

            Http::assertSent(function (Request $request) use ($timezone, $startDate): bool {
                parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

                return ($query['timezone'] ?? null) === $timezone
                    && ($query['start_date'] ?? null) === $startDate
                    && ($query['end_date'] ?? null) === CarbonImmutable::parse($startDate, $timezone)->addDays(6)->toDateString()
                    && ! isset($query['forecast_days']);
            });
        }
    }

    public function test_it_averages_real_hour_count_during_a_daylight_saving_transition(): void
    {
        $timezone = 'Europe/Lisbon';
        $startDate = '2026-03-28';
        CarbonImmutable::setTestNow(CarbonImmutable::parse($startDate.' 12:00', $timezone));
        $payload = $this->payload($startDate, $timezone);

        $transitionDate = '2026-03-29';
        $hours = 0;
        foreach ($payload['hourly']['time'] as $timestamp) {
            if (CarbonImmutable::parse($timestamp, $timezone)->setTimezone($timezone)->toDateString() === $transitionDate) {
                $hours++;
            }
        }
        $this->assertSame(23, $hours);

        Http::fake(fn () => Http::response($payload));

        $result = app(WeatherParser::class)->getWeatherData($this->url(), $timezone);

        $this->assertCount(7, $result);
        $this->assertSame($transitionDate, $result[1]['date']);
    }

    public function test_it_accepts_a_twenty_five_hour_local_day_when_daylight_saving_ends(): void
    {
        $timezone = 'Europe/Lisbon';
        $startDate = '2026-10-24';
        CarbonImmutable::setTestNow(CarbonImmutable::parse($startDate.' 12:00', $timezone));
        $payload = $this->payload($startDate, $timezone);
        $transitionDate = '2026-10-25';
        $hours = 0;

        foreach ($payload['hourly']['time'] as $timestamp) {
            if (CarbonImmutable::parse($timestamp, $timezone)->setTimezone($timezone)->toDateString() === $transitionDate) {
                $hours++;
            }
        }

        $this->assertSame(25, $hours);
        Http::fake(fn () => Http::response($payload));

        $result = app(WeatherParser::class)->getWeatherData($this->url(), $timezone);

        $this->assertCount(7, $result);
        $this->assertSame($transitionDate, $result[1]['date']);
    }

    public function test_it_rejects_incomplete_or_invalid_daily_data(): void
    {
        $timezone = 'Europe/Lisbon';
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01 12:00', $timezone));
        $payload = $this->payload('2026-12-01', $timezone);
        array_pop($payload['daily']['time']);

        Http::fake(fn () => Http::response($payload));

        $this->expectException(RuntimeException::class);
        app(WeatherParser::class)->getWeatherData($this->url(), $timezone);
    }

    public function test_it_rejects_a_seven_day_response_with_the_wrong_date_range(): void
    {
        $timezone = 'Europe/Lisbon';
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01 12:00', $timezone));

        Http::fake(fn () => Http::response($this->payload('2026-11-30', $timezone)));

        $this->expectException(RuntimeException::class);
        app(WeatherParser::class)->getWeatherData($this->url(), $timezone);
    }

    private function url(): string
    {
        return 'https://api.open-meteo.com/v1/forecast?latitude=38.7223&longitude=-9.1393&forecast_days=7&timezone=UTC';
    }

    private function payload(string $startDate, string $timezone): array
    {
        $dates = collect(range(0, 6))
            ->map(fn (int $offset) => CarbonImmutable::parse($startDate, $timezone)->addDays($offset)->toDateString())
            ->all();
        $hourlyTimes = [];

        foreach ($dates as $date) {
            $hour = CarbonImmutable::parse($date.' 00:00', $timezone);
            $end = $hour->addDay();

            while ($hour->lessThan($end)) {
                $hourlyTimes[] = $hour->format('Y-m-d\TH:i');
                $hour = $hour->addHour();
            }
        }

        return [
            'daily' => [
                'time' => $dates,
                'temperature_2m_max' => array_fill(0, 7, 20),
                'temperature_2m_min' => array_fill(0, 7, 10),
                'precipitation_sum' => array_fill(0, 7, 0),
                'wind_speed_10m_max' => array_fill(0, 7, 10),
                'weather_code' => array_fill(0, 7, 1),
            ],
            'hourly' => [
                'time' => $hourlyTimes,
                'relative_humidity_2m' => array_map(fn (int $index) => 50 + ($index % 7), array_keys($hourlyTimes)),
            ],
        ];
    }
}
