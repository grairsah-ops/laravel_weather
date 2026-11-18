@extends('layouts.app')

@section('title', $city->name)

@section('bodyClass', 'new-york sunny')

@section('content')

<h1>{{$city->name}}</h1>
      <p>{{ $data->updated_at }}</p>
<p>Temperature: {{ round($data->temperature, 1) }}°{{ $data->temperature_unit }}</p>
<p>Humidity: {{ $data->humidity }}</p>
<p>Wind speed: {{ $data->wind_speed }}</p>
<p>Wind gust: {{ $data->wind_gust }}</p>
<p>Precipitation: {{ $data->precipitation }}{{ $data->precipitation_unit }}</p>
<p>Condition: {{ $data->condition }}</p>

@endsection
