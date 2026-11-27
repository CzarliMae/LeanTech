<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - LeanTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
<main class="login-card">
    <a class="pos-logo" href="{{ route('home') }}"><span></span>LeanTech <small>POS</small></a>
    <div class="login-copy"><p class="pos-kicker">SECURE STAFF ACCESS</p><h1>Welcome back.</h1><p>Sign in to manage inventory, customers, staff, and sales.</p></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login.store') }}" class="pos-form">@csrf
        <label>Username<input name="username" value="{{ old('username') }}" required autofocus autocomplete="username"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <label class="check-field"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="button button-primary" type="submit">Sign in to POS</button>
    </form>
    <p class="login-hint">Demo: <code>admin</code> / <code>password</code></p>
</main>
</body>
</html>
