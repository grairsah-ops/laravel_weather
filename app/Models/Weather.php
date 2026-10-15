<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Weather extends Model
{
    protected $fillable = [
        'city_id',
        'date',
        'period',
        'temperature',
        'condition',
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
        string $condition,
        int $cityId,
        string $date,
        string $period
    ): Weather {
        return Weather::updateOrCreate(
            [
                'city_id' => $cityId,
                'date' => $date,
                'period' => $period,
            ],
            [
                'temperature' => (float) str_replace('°C', '', $data['temperature']),
                'humidity' => (float) str_replace('%', '', $data['humidity']),
                'precipitation' => (float) str_replace(' mm', '', $data['precipitation']),
                'wind_speed' => $data['wind_speed'],
                'condition' => $condition,
            ]
        );
    }
}
