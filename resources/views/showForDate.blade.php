@extends('layouts.app')

@section('title', $city->name)

@php
    $item = $weather->first();
    $weatherClass = 'unknown';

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
@endphp

@php
    $cityClass = strtolower(str_replace(' ', '-', $city->name));
@endphp

@section('bodyClass', $cityClass . ' ' . $weatherClass)

@section('content')
    <h1>Weather: {{ $city->name }}</h1>

    @if ($item && $weatherClass === 'unknown')
        <p>❓ Unknown weather condition</p>
    @endif

    @if ($item)
        <section>
            <h2>Weather — {{ $item->date }}</h2>

            <p>Maximum temperature: {{ $item->temperature_max }} °C</p>
            <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
            <p>Humidity: {{ round($item->humidity) }}%</p>
            <p>Wind speed: {{ round($item->wind_speed, 2) }} m/s</p>
            <p>Precipitation: {{ $item->precipitation }} mm</p>

            @if ($weatherClass === 'sunny')
                <p>☀️ Sunny</p>
            @elseif ($weatherClass === 'cloudy')
                <p>☁️ Cloudy</p>
            @elseif ($weatherClass === 'rainy')
                <p>🌧️ Rainy</p>
            @elseif ($weatherClass === 'foggy')
                <p>🌫️ Foggy</p>
            @elseif ($weatherClass === 'snowy')
                <p>❄️ Snowy</p>
            @elseif ($weatherClass === 'stormy')
                <p>⛈️ Stormy</p>
            @endif
        </section>
    @endif
@endsection
