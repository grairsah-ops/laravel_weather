<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentWeather extends Model
{
    protected $table = 'current_weather';

    protected $fillable = [
        'city_id',
        'temperature',
        'temperature_unit',
        'humidity',
        'wind_speed',
        'wind_gust',
        'precipitation',
        'precipitation_unit',
        'condition',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
