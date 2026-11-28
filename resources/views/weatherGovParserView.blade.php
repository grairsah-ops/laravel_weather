@extends('layouts.app')

@section('title', $city->name)

@php
    $weatherClass = 'unknown';

    if (in_array($data->condition, ['Cloudy', 'Partly Cloudy', 'Mostly Cloudy', 'IncreasingClouds'], false)) {
        $weatherClass = 'cloudy';
    } elseif (in_array($data->condition, ['Sunny', 'Mostly Sunny'], false)) {
        $weatherClass = 'sunny';
    } elseif (
        in_array($data->condition, ['Rain', 'Light Rain', 'Heavy Rain', 'Rain Showers', 'Showers'], false) ||
        str_contains($data->condition, 'Rain')) {
        $weatherClass = 'rainy';
    } elseif (in_array($data->condition, ['Snow', 'Light Snow'], false)) {
        $weatherClass = 'snowy';
    } elseif (in_array($data->condition, ['Fog', 'Freezing Fog', 'Patchy Fog'], false)) {
        $weatherClass = 'foggy';
    } elseif (in_array($data->condition, ['Storm', 'Thunderstorms'], false)) {
        $weatherClass = 'stormy';
    }
@endphp

@section('bodyClass', Str::slug($city->name) . ' ' . $weatherClass)

@section('content')
    <header class="new-admin-buttons">
        <nav class="admin-nav">

            <a href="{{ url('/') }}" class="admin-button">Back to Home</a>

            <a href="{{ url('/admin') }}" class="admin-button">Back to Admin</a>

            @if (Auth::guard('admin')->check())
                <form action="{{ url('admin/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            @endif
        </nav>
    </header>

    <h1>{{ $city->name }}</h1>

    <div class="updated-date">
    <p>{{ $data->updated_at }}</p>
    </div>
    <p>Temperature: {{ round($data->temperature, 1) }}°{{ $data->temperature_unit }}</p>
    <p>Humidity: {{ $data->humidity }}</p>
    <p>Wind speed: {{ $data->wind_speed }}</p>
    <p>Wind gust: {{ $data->wind_gust }}</p>
    <p>Precipitation: {{ $data->precipitation }}{{ $data->precipitation_unit }}</p>
    <p>
        Condition:
        @if ($weatherClass === 'sunny')
            ☀️
        @elseif ($weatherClass === 'cloudy')
            ☁️
        @elseif ($weatherClass === 'rainy')
            🌧️
        @elseif ($weatherClass === 'snowy')
            ❄️
        @elseif ($weatherClass === 'foggy')
            🌫️
        @elseif ($weatherClass === 'stormy')
            ⛈️
        @else
            ❓ Unknown weather condition:
        @endif
        {{ $data->condition }}
    </p>
@endsection
