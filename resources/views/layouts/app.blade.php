
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Weather')</title>

    
    
<link rel="stylesheet" href="{{ asset('css/common.css') }}">

@if (request()->routeIs('weather.gov.result'))
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endif

@if (request()->route('date'))
    <link rel="stylesheet" href="{{ asset('css/page/page.css') }}">
@elseif (request()->route('id'))
    <link rel="stylesheet" href="{{ asset('css/page/page.css') }}">
@else
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
@endif


</head>
<body id="top" class="@yield('bodyClass')">
    
     @yield('content')

</body>
</html>
