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
}
