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
        @if ($city->name === 'New York')
            <form action="{{ url('/admin/weather/gov-parser') }}" method="POST">
                @csrf

                <input type="hidden" name="city_id" value="{{ $city->id }}">

                <button type="submit">
                    Run Weather.gov Parser — New York
                </button>
            </form>
        @endif
        @foreach ($city->weather as $item)
            <p class="weather-date">Date: {{ $item->date }}</p>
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
            @php
                $code = (int) $item->weather_code;
                $condition = 'unknown';
                if ($code === 0) {
                    $condition = 'sunny';
                } elseif (in_array($code, [1, 2, 3])) {
                    $condition = 'cloudy';
                } elseif (in_array($code, [45, 48])) {
                    $condition = 'foggy';
                } elseif (in_array($code, [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82])) {
                    $condition = 'rainy';
                } elseif (in_array($code, [71, 73, 75, 77, 85, 86])) {
                    $condition = 'snowy';
                } elseif (in_array($code, [95, 96, 99])) {
                    $condition = 'stormy';
                }
            @endphp

            <p>Weather code: {{ $code }} : {{ ucfirst($condition) }}</p>
            <br>
        @endforeach
    @endforeach
@endsection
