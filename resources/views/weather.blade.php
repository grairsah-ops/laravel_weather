@extends('layouts.app')

@section('title', 'Weather')

@section('content')

    <h1>Weather</h1>

    <a href="{{ url('/admin') }}" class="admin-link">Admin</a>

    <main>
       @foreach($cities as $city)
           <p>
               <a href="{{ url('/weather/'. $city->id) }}">{{ $city->name }}</a> 
          </p>
       @endforeach 
    </main>

@endsection