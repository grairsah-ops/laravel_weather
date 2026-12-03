<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Weather extends Model
{
    protected $fillable = [
        'city_id',
        'date',
        'temperature_max',
        'temperature_min',
        'temperature',
        'weather_code',
        'humidity',
        'wind_speed',
        'precipitation',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public static function store(
        array $data,
        int $cityId
    ): Weather {

        return Weather::updateOrCreate(
            [
                'city_id' => $cityId,
                'date' => $data['date'],
            ],
            [
                'temperature_max' => $data['temperature_max'],
                'temperature_min' => $data['temperature_min'],
                'temperature' => $data['temperature'],
                'weather_code' => $data['weather_code'],
                'humidity' => $data['humidity'],
                'wind_speed' => $data['wind_speed'],
                'precipitation' => $data['precipitation'],
            ]
        );
    }

    public static function deleteOldForecast(int $cityId, array $dates): void
    {
        Weather::where('city_id', $cityId)
            ->whereNotIn('date', $dates)
            ->delete();
    }

    public static function updateForecast(array $data, int $cityId): void
    {
        $dates = array_column($data, 'date');

        if (count($data) !== 7 || count(array_unique($dates)) !== 7) {
            throw new InvalidArgumentException('A forecast must contain exactly seven unique dates.');
        }

        $firstDate = CarbonImmutable::createFromFormat('!Y-m-d', $dates[0]);

        if (! $firstDate || $dates !== collect(range(0, 6))->map(fn (int $offset) => $firstDate->addDays($offset)->toDateString())->all()) {
            throw new InvalidArgumentException('Forecast dates must be seven consecutive calendar days.');
        }

        foreach ($data as $dayData) {
            foreach (['date', 'temperature_max', 'temperature_min', 'temperature', 'weather_code', 'humidity', 'wind_speed', 'precipitation'] as $field) {
                if (! array_key_exists($field, $dayData)) {
                    throw new InvalidArgumentException("Forecast day is missing {$field}.");
                }
            }
        }

        $attempt = 0;

        while (true) {
            $attempt++;

            try {
                DB::transaction(function () use ($data, $dates, $cityId): void {
                    foreach ($data as $dayData) {
                        self::store($dayData, $cityId);
                    }

                    self::deleteOldForecast($cityId, $dates);
                });

                return;
            } catch (QueryException $exception) {
                $isSqliteLock = str_contains(strtolower($exception->getMessage()), 'database is locked');

                if (! $isSqliteLock || $attempt >= 5) {
                    throw $exception;
                }

                usleep($attempt * 100_000);
            }
        }
    }
}
