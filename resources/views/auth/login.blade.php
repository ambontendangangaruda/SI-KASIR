<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kasir Toko</title>

    <!-- Link ke file CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

    <div class="login-container">
        <h2 class="login-title">SISTEM KASIR TOKO</h2>

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="input-box">
                <input type="text"
       name="username"
       placeholder="Username"
       required
       autofocus>
            </div>

            <div class="input-box">
                <div class="input-box password-box">
    <input type="password"
           name="password"
           id="password"
           placeholder="Password"
           required>

    <span class="toggle-password" onclick="togglePassword()">
        👁️
    </span>
</div>
            </div>

            <button type="submit" class="btn-login">LOGIN</button>
        </form>

    </div>
<script>
function togglePassword() {
    const password = document.getElementById('password');

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }
}
</script>
</body>
</html>
