<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CurrentWeather;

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

        $city = City::findOrFail($id);

        $weather = $city->weather()
            ->whereDate('date', '>=', $city->localToday())
            ->orderBy('date')
            ->get();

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

        if (! $cityWithWeather) {
            abort(404);
        }

        return view('showForDate', [
            'city' => $cityWithWeather,
            'weather' => $cityWithWeather->weather,
        ]);
    }

    public function showGovResult()
    {
        $id = request()->route('id');
        $city = City::findOrFail($id);
        $data = CurrentWeather::where('city_id', $city['id'])->first();

        if ($data === null) {
            abort(404);
        }

        return view('weatherGovParserView', [
            'city' => $city,
            'data' => $data,
        ]);
    }
}
