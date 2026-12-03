<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminMiddleware;
use App\Models\City;
use App\Models\Weather;
use App\Services\WeatherParser;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Database\Seeders\CitySeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use PDOException;
use RuntimeException;
use Tests\TestCase;

class WeatherForecastTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_invalid_api_response_does_not_delete_existing_forecast(): void
    {
        $this->seed(CitySeeder::class);
        $city = City::where('name', 'Lisbon')->firstOrFail();
        $old = $this->day('2026-11-30');
        Weather::store($old, $city->id);
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01 12:00', $city->timezone));
        Http::fake(fn () => Http::response(['daily' => ['time' => []], 'hourly' => []]));

        $this->artisan('weather:parse', ['city_id' => $city->id])
            ->expectsOutputToContain('Forecast update failed for Lisbon')
            ->assertExitCode(1);

        $this->assertDatabaseHas('weather', ['city_id' => $city->id, 'date' => '2026-11-30']);
        $this->assertSame(1, Weather::where('city_id', $city->id)->count());
    }

    public function test_forecast_replacement_is_atomic_when_a_day_fails_to_save(): void
    {
        $city = $this->city('Lisbon', 'Europe/Lisbon');
        Weather::store($this->day('2026-11-30'), $city->id);
        $created = 0;

        Weather::creating(function () use (&$created): void {
            $created++;

            if ($created === 2) {
                throw new RuntimeException('Simulated write failure');
            }
        });

        try {
            Weather::updateForecast($this->week('2026-12-01'), $city->id);
            $this->fail('Expected the simulated database write failure.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated write failure', $exception->getMessage());
        }

        $this->assertSame(['2026-11-30'], Weather::where('city_id', $city->id)->orderBy('date')->pluck('date')->all());
    }

    public function test_sqlite_database_lock_is_retried(): void
    {
        $city = $this->city('Lisbon', 'Europe/Lisbon');
        $locked = false;

        $attempts = 0;
        DB::shouldReceive('transaction')->twice()->andReturnUsing(function (callable $callback) use (&$attempts): mixed {
            $attempts++;

            if ($attempts === 1) {
                throw new QueryException('sqlite', 'insert into "weather"', [], new PDOException('database is locked'));
            }

            return $callback();
        });

        Weather::updateForecast($this->week('2026-12-01'), $city->id);

        $this->assertSame(2, $attempts);
        $this->assertSame(7, Weather::where('city_id', $city->id)->count());
    }

    public function test_parse_command_continues_after_a_city_fails(): void
    {
        $this->seed(CitySeeder::class);
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01 12:00:00Z'));

        $this->mock(WeatherParser::class, function ($mock): void {
            $mock->shouldReceive('getWeatherData')->times(3)->andReturnUsing(function (string $url, string $timezone): array {
                if ($timezone === 'America/New_York') {
                    throw new RuntimeException('Simulated API outage');
                }

                return $this->week(CarbonImmutable::now($timezone)->toDateString());
            });
        });

        $this->artisan('weather:parse')
            ->expectsOutputToContain('Forecast update failed for New York')
            ->expectsOutputToContain('Forecast updated: Lisbon')
            ->assertExitCode(1);

        $this->assertSame(7, Weather::where('city_id', City::where('name', 'Buenos Aires')->value('id'))->count());
        $this->assertSame(0, Weather::where('city_id', City::where('name', 'New York')->value('id'))->count());
        $this->assertSame(7, Weather::where('city_id', City::where('name', 'Lisbon')->value('id'))->count());
    }

    public function test_admin_shows_seven_days_from_each_citys_local_date(): void
    {
        $this->seed(CitySeeder::class);
        CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-12-01T01:00:00Z'));

        foreach (City::all() as $city) {
            $this->assertSame(7, count($this->week($city->localToday())));
            Weather::updateForecast($this->week($city->localToday()), $city->id);
        }

        $this->withoutMiddleware(AdminMiddleware::class)
            ->get('/admin')
            ->assertOk()
            ->assertSee('2026-11-30')
            ->assertSee('2026-12-06')
            ->assertSee('2026-12-07');

        $response = $this->get('/admin');
        $this->assertSame(21, substr_count($response->getContent(), 'class="weather-date"'));
    }

    private function city(string $name, string $timezone): City
    {
        return City::create([
            'name' => $name,
            'weather_url' => 'https://api.open-meteo.com/v1/forecast',
            'timezone' => $timezone,
            'latitude' => 0,
            'longitude' => 0,
        ]);
    }

    private function week(string $startDate): array
    {
        return collect(range(0, 6))
            ->map(fn (int $offset) => $this->day(CarbonImmutable::parse($startDate)->addDays($offset)->toDateString()))
            ->all();
    }

    private function day(string $date): array
    {
        return [
            'date' => $date,
            'temperature_max' => 20,
            'temperature_min' => 10,
            'temperature' => 15,
            'weather_code' => 1,
            'humidity' => 50,
            'wind_speed' => 2,
            'precipitation' => 0,
        ];
    }
}
