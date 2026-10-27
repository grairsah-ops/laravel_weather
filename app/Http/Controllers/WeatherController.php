<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Weather;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function index()
    {
        $cities = City::all();

        if ($cities->isEmpty()) {
            abort(404);
        }

        return view('weather', [
            'cities' => $cities,
        ]);
    }

    public function show()
    {
        $id = request()->route('id');

        $city = City::find($id);

        if (!$city) {
            abort(404);
        }

        $weather = $city->weather;

        return view('weather_show', [
            'city' => $city,
            'weather' => $weather,
        ]);
    }

    public function showDate()
    {
        $id = request()->route('id');
        $date = request()->route('date');

        $cityWithWeather = City::with([
            'weather' => function ($query) use ($date) {
                $query->where('date', $date);
            },
        ])
            ->where('id', $id)
            ->whereHas('weather', function ($query) use ($date) {
                $query->where('date', $date);
            })
            ->first();

        if (!$cityWithWeather) {
            abort(404);
        }

        return view('showForDate', [
            'city' => $cityWithWeather,
            'weather' => $cityWithWeather->weather,
        ]);
    }
}
