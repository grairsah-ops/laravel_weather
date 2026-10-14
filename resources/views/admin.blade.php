<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Admin</h1>

    @foreach ($cities as $city)
        <h2>{{ $city->name }}</h2>
        <p>ID: {{ $city->id }}</p>

        <form action="{{ url('/admin/weather/parser') }}" method="POST">
            @csrf
            <input type="hidden" name="city_id" value="{{ $city->id }}">
            <button type="submit">Run Parser — {{ $city->name }}</button>
        </form>
    @endforeach

        <br><br>
        
    <form action="{{ url('admin/logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
</form>
</body>
</html>