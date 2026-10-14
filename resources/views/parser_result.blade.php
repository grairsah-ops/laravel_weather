<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <h1>Parser Result</h1>

    <h2>{{ $city->name }}</h2>
    <p>ID: {{ $city->id }}</p>

    <div>
        @foreach ($data as $key => $elem)
            <p>{{ $key }}: {{ $elem }}</p>
        @endforeach
    </div>

    <p>Condition: {{ $condition }}</p>

    <a href="{{ url('/admin') }}">Back to Admin</a>

    <br><br>

    <form action="{{ url('admin/logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
</body>
</html>
