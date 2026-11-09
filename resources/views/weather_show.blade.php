@extends('layouts.app')

@section('title', $city->name)

@php
    $weatherClass = '';
    $item = $weather->first();

    if ($item) {
        $code = (int) $item->weather_code;
        
        if ($code === 0) {
            $weatherClass = 'sunny';
        } elseif (in_array($code, [1, 2, 3])) {
            $weatherClass = 'cloudy';
        } elseif (in_array($code, [51, 53, 55, 61, 63, 65, 81, 82])) {
            $weatherClass = 'rainy';
        }
    }

    $cityClass = strtolower(str_replace(' ', '-', $city->name));
@endphp

@section('bodyClass', $cityClass . ' ' . $weatherClass)

@section('content')

    <div class="page-header">
        <h1>{{ $city->name }}</h1>
         <p id="top"></p>
        <a href="{{ url('/admin') }}" class="admin-link">Admin</a>
    </div>
    <main>
        @foreach ($weather as $item)
            @if ($item->date === date('Y-m-d'))
                <section>
                    <h2>Today — {{ $item->date }}</h2>

                    <p>Maximum temperature: {{ $item->temperature_max }} °C</p>
                    <p>Minimum temperature: {{ $item->temperature_min }} °C</p>
                    <p>Humidity: {{ round($item->humidity) }}%</p>
                    <p>Wind speed: {{ $item->wind_speed }} km/h</p>
                    <p>Precipitation: {{ $item->precipitation }} mm</p>
                    <p>{{ ucfirst($weatherClass) }}</p>
                </section>
            @endif
        @endforeach

        <h2>Forecast for the next few days</h2>

        @foreach ($weather as $item)
            @if ($item->date > date('Y-m-d'))
                <a class="forecast-link" href="{{ url('/weather/' . $city->id . '/' . $item->date) }}">
                    {{ $item->date }}
                </a>
                <br><br>
            @endif
        @endforeach
    </main>
    <a href="#top" class="back-to-top" aria-label="Наверх">↑</a>
@endsection
