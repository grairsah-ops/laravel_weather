<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class City extends Model
{
    protected $fillable = [
        'name',
        'weather_url',
        'latitude',
        'longitude',
        'weather_gov_url',
        'precipitation_url',
    ];

    public function weather(): HasMany
    {
        return $this->hasMany(Weather::class);
    }

    public function currentWeather(): HasOne
    {
        return $this->hasOne(CurrentWeather::class);
    }

}
