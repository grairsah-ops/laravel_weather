@extends('layouts.admin')

@section('title', 'Admin Login')

@section('bodyClass', 'admin-page')

@section('content')
    <div class="page-header">
        <h1>Admin Login</h1>
    </div>

    <div class="login-container">
        <h2>Administrator Access</h2>
        <p class="login-description">Please enter your credentials</p>

        <form action="{{ route('admin.auth.login') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="login">Login</label>
                    <input
                        type="text"
                        id="login"
                        name="login"
                        placeholder="Enter your login"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="pass">Password</label>
                    <input
                        type="password"
                        id="pass"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <label class="show-password">
                    <input type="checkbox" id="checkPass">
                    Show Password
                </label>
            </div>

            <button type="submit" class="login-button">Sign In</button>
        </form>
    </div>

    <script>
        document.getElementById('checkPass').addEventListener('change', function () {
            document.getElementById('pass').type =
                this.checked ? 'text' : 'password';
        });
    </script>
@endsection