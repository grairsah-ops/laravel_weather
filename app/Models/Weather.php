<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
