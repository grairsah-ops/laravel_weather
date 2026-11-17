@extends('layouts.admin')

@section('title', 'Admin')

@section('content')

    <h1>Admin</h1>
    

    <a href="{{ url('/admin/add_city') }}" class="add-city-link">
        Add City
    </a>


    @foreach ($cities as $city)
        <h2>{{ $city->name }}</h2>
        <p>ID: {{ $city->id }}</p>
        <form action="{{ url('/admin/weather/parser') }}" method="POST">
            @csrf

            <input type="hidden" name="city_id" value="{{ $city->id }}">

            <button type="submit">
                Run Parser — {{ $city->name }}
            </button>
        </form>
        <form action="{{ url('/admin/weather/gov-parser') }}" method="POST">
    @csrf

    <input type="hidden" name="city_id" value="2">

    <button type="submit">
        Run Weather.gov Parser — New York
    </button>
</form>
        @foreach ($city->weather as $item)
            <p>Date: {{ $item->date }}</p>
            <a href="{{ url('/admin/weather/' . $item->id . '/edit') }}" class="edit-link">
                Edit Weather
            </a>

            <a href="{{ url('/api/weather') }}?city={{ urlencode($city->name) }}&date={{ $item->date }}"
                target="_blank" class="edit-link">
                View JSON
            </a>
            <p>Maximum temperature: {{ $item->temperature_max }} °C </p>
            <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
            <p>Humidity: {{ round($item->humidity) }}%</p>
            <p>Wind speed: {{ round($item->wind_speed, 2) }} m/s</p>
            <p>Precipitation: {{ $item->precipitation }} mm</p>
            <p>Weather code: {{ $item->weather_code }}</p>
            <br>
            @endforeach
    @endforeach
@endsection