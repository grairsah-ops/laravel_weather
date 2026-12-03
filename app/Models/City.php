<?php

namespace App\Models;

use Carbon\CarbonImmutable;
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
        'timezone',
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

    public function localToday(): string
    {
        return CarbonImmutable::now($this->timezone ?: config('app.timezone'))->toDateString();
    }
}
