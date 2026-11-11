@extends('layouts.admin')

@section('title', 'Parser Result')

@section('bodyClass', 'parser-result-page')

@section('showAdminLink', true)

@section('content')

    <h1 id="top">Parser Result</h1>

    <h2>{{ $city->name }}</h2>
    <p>ID: {{ $city->id }}</p>

    @php
        $condition = '';
    @endphp

    <div>
        @foreach ($data as $elem)
            <p class="weather-date">Date: {{ $elem['date'] }}</p>
            <p>Maximum temperature: {{ $elem['temperature_max'] }} °C</p>
            <p>Minimum temperature: {{ $elem['temperature_min'] }} °C</p>
            <p>Humidity: {{ round($elem['humidity']) }} %</p>
            <p>Wind speed: {{ round($elem['wind_speed'], 2) }} m/s</p>
            <p>Precipitation: {{ $elem['precipitation'] }} mm</p>

            @php
                $code = (int) $elem['weather_code'];

                if ($code === 0) {
                    $condition = 'sunny';
                } elseif (in_array($code, [1, 2, 3, 45, 48])) {
                    $condition = 'cloudy';
                } elseif (in_array($code, [51, 53, 55, 61, 63, 65, 81, 82, 95])) {
                    $condition = 'rainy';
                }
            @endphp

            <p>Weather code: {{ $code }} : {{ ucfirst($condition) }}</p>
        @endforeach
    </div>

    <a href="#top" class="back-to-top">↑</a>
    
@endsection