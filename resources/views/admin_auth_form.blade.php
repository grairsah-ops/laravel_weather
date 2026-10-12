<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход администратора</title>
</head>
<body>
    <h1>Вход администратора</h1>

    <form action="{{ route('admin.auth.login') }}" method="POST">
        @csrf

        <label for="login">Login:</label>
        <input type="text" id="login" name="login" required>

        <br><br>

        <label for="pass">Password:</label>
        <input type="password" id="pass" name="password" required>

        <label>
            <input type="checkbox" id="checkPass">
            Show Password
        </label>

        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <br><br>

        <button type="submit">Войти</button>
    </form>

    <script>
        document.getElementById('checkPass').addEventListener('change', function () {
            document.getElementById('pass').type =
                this.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
