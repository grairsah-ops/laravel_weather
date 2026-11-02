<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/common.css') }}">

    <title>@yield('title', 'Admin')</title>
</head>
<body class="admin-page @yield('bodyClass')">
    <header class="admin-header">
        <nav class="admin-nav">
            <a href="{{ url('/') }}" class="admin-button">Back to Home</a>

            @if (session()->has('admin'))
                @hasSection('showAdminLink')
                    <a href="{{ url('/admin') }}" class="admin-button">Back to Admin</a>
                @endif

                <form action="{{ url('admin/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-button">Logout</button>
                </form>
            @endif
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>