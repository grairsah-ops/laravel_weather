<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Weather;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $cities = City::with(['weather' => fn ($query) => $query->orderBy('date')])->get();

        $cities->each(function (City $city): void {
            $city->setRelation('weather', $city->weather->filter(
                fn (Weather $weather) => $weather->date >= $city->localToday()
            )->values());
        });

        return view('admin.index', [
            'cities' => $cities,
        ]);
    }

    public function edit(int $id)
    {
        $weather = Weather::find($id);

        if (! $weather) {
            abort(404);
        }

        return view('admin.edit', [
            'weather' => $weather,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'temperature_max' => 'required|numeric',
            'temperature_min' => 'required|numeric',
            'humidity' => 'required|numeric|min:0|max:100',
            'wind_speed' => 'required|numeric|min:0',
            'precipitation' => 'required|numeric|min:0',
            'weather_code' => 'required|integer|min:0',
        ]);

        $weather = Weather::findOrFail($id);
        $weather->update($validated);
        if (! $weather) {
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
            'timezone' => 'required|timezone',

        ]);

        City::create([
            'name' => $validated['city_name'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'timezone' => $validated['timezone'],
            'weather_url' => $validated['weather_url'],
        ]);

        return redirect()->route('admin.index')->with('success', 'City added successfully.');
    }
}
