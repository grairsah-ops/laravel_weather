 @extends('layouts.admin')

@section('title', 'Add City')

@section('content')

<h1>Add City</h1>

<a href="{{ url('/admin') }}" class="admin-button">Back to Admin</a>

<div class="add-city-form">

<form action="{{ url('/admin/add_city') }}" method="POST">
    @csrf
    <div class="city-fields">
<div class="city-field">
    <label for="city_name">City name:</label>
    <input type="text" id="city_name" name="city_name" required>
</div>

<div class="city-field">
    <label for="latitude">Latitude:</label>
    <input type="number" step="any" id="latitude" name="latitude" required>
</div>

<div class="city-field">
    <label for="longitude">Longitude:</label>
    <input type="number" step="any" id="longitude" name="longitude" required>
</div>
<div class="city-field">
    <label for="timezone">IANA timezone:</label>
    <input type="text" id="timezone" name="timezone" placeholder="Europe/Lisbon" required>
</div>
<div class="city-field">
    <label for="weather_url">Weather API URL:</label>
    <input type="url" id="weather_url" name="weather_url" required>
</div>
</div>
    <button type="submit" class="add">Add City</button>
</form>

</div>
@endsection
