<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <title>@yield('title', 'Admin')</title>
</head>
<body id="top" class="admin-page @yield('bodyClass')">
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
@if (!request()->is('admin/auth/form'))
    <a href="#top" class="back-to-top" aria-label="Up">↑</a>
@endif

</body>
</html>