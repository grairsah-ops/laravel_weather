<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'name',
        'weather_url',
        'latitude',
        'longitude'
    ];

    public function weather(): HasMany
    {
        return $this->hasMany(Weather::class);
    }

}
