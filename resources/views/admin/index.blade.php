@extends('layouts.admin')

@section('title', 'Admin')

<a href="{{ url('/admin/add_city') }}" class="add-city-link">
  Add City
</a>

@section('content')

    <h1>Admin</h1>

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
        @foreach ($city->weather as $item)
            <p>Date: {{ $item->date }}</p>
            <a href="{{ url('/admin/weather/' . $item->id . '/edit') }}" class="edit-link">
                Edit Weather
            </a>
            <p>Maximum temperature: {{ $item->temperature_max }} °C </p>
            <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
            <p>Humidity: {{ round($item->humidity) }}%</p>
            <p>Wind speed: {{ $item->wind_speed }} km/h</p>
            <p>Precipitation: {{ $item->precipitation }} mm</p>
            <p>Weather code: {{ $item->weather_code }}</p>
            <br>
            @endforeach
    @endforeach
@endsection