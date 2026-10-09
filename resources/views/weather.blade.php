<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather</title>
    </head>
<body>
    <h1>Weather</h1>
        <form action="{{ url('/admin/weather/parser') }}" method="POST">        @csrf
        <button type="submit">Run Parser</button>
    </form>
</body>
</html>