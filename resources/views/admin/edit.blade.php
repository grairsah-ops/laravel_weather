@extends('layouts.admin')

@section('title', 'Edit Weather')

@section('content')


<div class="page-header">
    <h1>Edit Weather</h1>
    <h2>Edit Weather for {{ $weather->city->name }} on {{ $weather->date }}</h2>
</div>
<div class="edit-weather-form">
 <form action="{{ url('/admin/weather/' . $weather->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="temperature_max">Maximum Temperature (°C):</label>
        <input type="number" name="temperature_max" id="temperature_max" value="{{ old('temperature_max', $weather->temperature_max) }}" step="any" required>

        <label for="temperature_min">Minimum Temperature (°C):</label>
        <input type="number" name="temperature_min" id="temperature_min" value="{{ old('temperature_min', $weather->temperature_min) }}" step="any" required>

        <label for="humidity">Humidity (%):</label>
        <input type="number" name="humidity" id="humidity" value="{{ old('humidity', round($weather->humidity)) }}" min="0" max="100" step="any" required>

        <label for="wind_speed">Wind Speed (m/s):</label>
        <input type="number" name="wind_speed" id="wind_speed" value="{{ old('wind_speed', round($weather->wind_speed, 1)) }}" min="0" step="0.1" required>

        <label for="precipitation">Precipitation (mm):</label>
        <input type="number" name="precipitation" id="precipitation" value="{{ old('precipitation', $weather->precipitation) }}" min="0" step="any" required>

        <label for="weather_code">Weather Code:</label>
        <input type="number" name="weather_code" id="weather_code" value="{{ old('weather_code', $weather->weather_code) }}" min="0" required>

        <button type="submit">Update Weather</button>
    </form>
</div>
@endsection