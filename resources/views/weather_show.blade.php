@extends('layouts.app')

@section('title', $city->name)

@section('content')
    <h1>{{ $city->name }}</h1>

    <a href="{{ url('/admin') }}" class="admin-link">Admin</a>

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
                </section>

            @endif
        @endforeach

            <h2>Forecast for the next few days</h2>

        @foreach ($weather as $item)
            @if ($item->date !== date('Y-m-d'))
                
                <a href="{{ url('/weather/' . $city->id . '/' . $item->date) }}">{{ $item->date }}</a>
                <br><br>
                

            @endif
        @endforeach
    </main>
@endsection
