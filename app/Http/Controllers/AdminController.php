<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Weather;

class AdminController extends Controller
{
    public function index()
    {
        $cities = City::with('weather')->get();
        return view('admin.index', [
            'cities' => $cities
        ]);
        
    }

    public function edit($id)
    {
        $weather = Weather::find($id);

        if (!$weather) {
            abort(404);
        }

        return view('admin.edit', [
            'weather' => $weather,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'temperature_max' =>'required|numeric',
            'temperature_min' =>'required|numeric',
            'humidity' =>'required|numeric|min:0|max:100',
            'wind_speed' => 'required|numeric|min:0',
            'precipitation' => 'required|numeric|min:0',
            'weather_code' => 'required|integer|min:0',
        ]);

        $weather = Weather::findOrFail($id);
        $weather->update($validated);
        if (!$weather) {
            abort(404);
        }

        return redirect()->route('admin.index')->with('success', 'Weather data updated successfully.');
    }

    public function addCityForm()
    {
        return view('admin.add_city');
    }

    public function addCity(Request $request)
    {

        $validated = $request->validate([
            'city_name' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'weather_url' => 'required|url',

        ]);

        City::create([
            'name' => $validated['city_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'weather_url' => $validated['weather_url'],
        ]);
        return redirect()->route('admin.index')->with('success', 'City added successfully.');
    }
}
