@extends('layouts.app')

@section('title', $city->name)

@php
    $item = $weather->first();
    $weatherClass = '';

    if ($item) {
        $code = (int) $item->weather_code;

        if ($code === 0) {
            $weatherClass = 'sunny';
        } elseif (in_array($code, [1, 2, 3, 45, 48])) {
            $weatherClass = 'cloudy';
        } elseif (in_array($code, [51, 53, 55, 61, 63, 65, 81, 82, 95])) {
            $weatherClass = 'rainy';
        }
    }
@endphp

@php
   $cityClass = strtolower(str_replace(' ', '-', $city->name));
@endphp

@section('bodyClass', $cityClass . ' ' . $weatherClass)

@section('content')
    <h1>Weather: {{ $city->name }}</h1>

    @if ($item)
        <section>
            <h2>Weather — {{ $item->date }}</h2>

            <p>Maximum temperature: {{ $item->temperature_max }} °C</p>
            <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
            <p>Humidity: {{ round($item->humidity) }}%</p>
            <p>Wind speed: {{ round($item->wind_speed, 2) }} m/s</p>
            <p>Precipitation: {{ $item->precipitation }} mm</p>

            @if ($weatherClass === 'sunny')
                <p>Sunny</p>
            @elseif ($weatherClass === 'cloudy')
                <p>Cloudy</p>
            @elseif ($weatherClass === 'rainy')
                <p>Rainy</p>
            @endif
        </section>
    @endif
@endsection
