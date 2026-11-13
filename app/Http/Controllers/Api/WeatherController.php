<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Weather;


class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $cityName = $request->query('city');
        $date = $request->query('date');

        $city = City::where('name', $cityName)->first();

        if (!$city) {
            return response()->json([
                'message' => 'city not found',
            ], 404);
        }
        
        $weather = Weather::where('city_id', $city->id)
             ->where('date', $date)->first();

        if (!$weather) {
            return response()->json([
                'message' => 'date not found',
            ], 404);
        }

        return response()->json([
            'city' => $city->name,
            'id' => $city->id,
            'date' => $weather->date,
            'temperature_max' => $weather->temperature_max,
            'temperature_min' => $weather->temperature_min,
            'temperature' => $weather->temperature,
            'humidity' => round($weather->humidity, 2),
            'wind_speed' => round($weather->wind_speed, 2),
            'precipitation' => $weather->precipitation,

        ]);

    }
}



