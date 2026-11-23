@extends('layouts.admin')

@section('title', 'Parser Result')

@section('bodyClass', 'parser-result-page')

@section('showAdminLink', true)

@section('content')

    <h1 id="top">Parser Result</h1>

    <h2>{{ $city->name }}</h2>
    <p>ID: {{ $city->id }}</p>

    <div>
        @foreach ($data as $elem)
            <p class="weather-date">Date: {{ $elem['date'] }}</p>
            <p>Maximum temperature: {{ $elem['temperature_max'] }} °C</p>
            <p>Minimum temperature: {{ $elem['temperature_min'] }} °C</p>
            <p>Humidity: {{ round($elem['humidity']) }} %</p>
            <p>Wind speed: {{ round($elem['wind_speed'], 2) }} m/s</p>
            <p>Precipitation: {{ $elem['precipitation'] }} mm</p>

            @php

                $condition = 'unknown';

                $code = (int) $elem['weather_code'];
                if ($code === 0) {
                    $condition = 'sunny';
                } elseif (in_array($code, [1, 2, 3])) {
                    $condition = 'cloudy';
                } elseif (in_array($code, [51, 53, 55, 56, 57, 61, 63, 65, 66, 67, 80, 81, 82])) {
                    $condition = 'rainy';
                } elseif (in_array($code, [45, 48])) {
                    $condition = 'foggy';
                } elseif (in_array($code, [71, 73, 75, 77, 85, 86])) {
                    $condition = 'snowy';
                } elseif (in_array($code, [95, 96, 99])) {
                    $condition = 'stormy';
                } else {
                    $condition = 'unknown';
                }
            @endphp

            <p>
                Weather code: {{ $code }} :

                @if ($condition === 'sunny')
                    ☀️ Sunny
                @elseif ($condition === 'cloudy')
                    ☁️ Cloudy
                @elseif ($condition === 'rainy')
                    🌧️ Rainy
                @elseif ($condition === 'foggy')
                    🌫️ Foggy
                @elseif ($condition === 'snowy')
                    ❄️ Snowy
                @elseif ($condition === 'stormy')
                    ⛈️ Stormy
                @endif
            </p>
        @endforeach
    </div>

    <a href="#top" class="back-to-top">↑</a>

@endsection
