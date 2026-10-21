<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function index()
    {
        $cities = City::all();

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
}