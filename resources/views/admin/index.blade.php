@extends('layouts.admin')

@section('title', 'Admin')

@section('content')
    <h1>Admin</h1>

    @foreach ($cities as $city)
        <h2>{{ $city->name }}</h2>
        <p>ID: {{ $city->id }}</p>

        <form action="{{ url('/admin/weather/parser') }}" method="POST">
            @csrf

            <input type="hidden" name="city_id" value="{{ $city->id }}">

            <button type="submit">
                Run Parser — {{ $city->name }}
            </button>
        </form>
    @endforeach
@endsection