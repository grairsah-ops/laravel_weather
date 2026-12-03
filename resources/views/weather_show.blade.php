@extends('layouts.app')

@section('title', $city->name)

@php
    $today = $city->localToday();
    $weatherClass = 'unknown';
    $item = $weather->firstWhere('date', $today);

    if ($item) {
        $code = (int) $item->weather_code;

        if ($code === 0) {
            $weatherClass = 'sunny';
        } elseif (in_array($code, [1, 2, 3])) {
            $weatherClass = 'cloudy';
        } elseif (in_array($code, [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82])) {
            $weatherClass = 'rainy';
        } elseif (in_array($code, [45, 48])) {
            $weatherClass = 'foggy';
        } elseif (in_array($code, [71, 73, 75, 77, 85, 86])) {
            $weatherClass = 'snowy';
        } elseif (in_array($code, [95, 96, 99])) {
            $weatherClass = 'stormy';
        }
    }

    $cityClass = strtolower(str_replace(' ', '-', $city->name));
@endphp

@section('bodyClass', $cityClass . ' ' . $weatherClass)

@section('content')
    @if ($item && $weatherClass === 'unknown')
        <p>❓ Unknown weather condition</p>
    @endif

    <div class="page-header">
        <h1>{{ $city->name }}</h1>
        <p id="top"></p>
        <a href="{{ url('/admin') }}" class="admin-link">Admin</a>
    </div>
    <main>
        @foreach ($weather as $item)
            @if ($item->date === $today)
                <section>
                    <h2>Today — {{ $item->date }}</h2>

                    <p>Maximum temperature: {{ $item->temperature_max }} °C</p>
                    <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
                    <p>Humidity: {{ round($item->humidity) }}%</p>
                    <p>Wind speed: {{ round($item->wind_speed, 2) }} m/s</p>
                    <p>Precipitation: {{ $item->precipitation }} mm</p>
                    <p>
                        @if ($weatherClass === 'sunny')
                            ☀️ Sunny
                        @elseif ($weatherClass === 'cloudy')
                            ☁️ Cloudy
                        @elseif ($weatherClass === 'rainy')
                            🌧️ Rainy
                        @elseif ($weatherClass === 'foggy')
                            🌫️ Foggy
                        @elseif ($weatherClass === 'snowy')
                            ❄️ Snowy
                        @elseif ($weatherClass === 'stormy')
                            ⛈️ Stormy
                        @endif
                    </p>
                </section>
            @endif
        @endforeach

        <h2>Forecast for the next few days</h2>

        @foreach ($weather as $item)
            @if ($item->date > $today)
                <a class="forecast-link" href="{{ url('/weather/' . $city->id . '/' . $item->date) }}">
                    {{ $item->date }}
                </a>
                <br><br>
            @endif
        @endforeach
    </main>
    <a href="#top" class="back-to-top" aria-label="Наверх">↑</a>
@endsection
