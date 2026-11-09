 @extends('layouts.admin')

@section('title', 'Add City')

@section('content')

<h1>Add City</h1>

<form action="{{ url('/admin/add_city') }}" method="POST">
    @csrf

    <label for="city_name">City name:</label>
    <input type="text" id="city_name" name="city_name" required>

    <label for="latitude">Latitude:</label>
    <input type="number" step="any" id="latitude" name="latitude" required>

    <label for="longitude">Longitude:</label>
    <input type="number" step="any" id="longitude" name="longitude" required>

    <label for="weather_url">Weather API URL:</label>
    <input type="url" id="weather_url" name="weather_url" required>

    <button type="submit">Add City</button>
</form>

@endsection