<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - LeanTech POS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="pos-body">
<div class="pos-shell">
    <aside class="pos-sidebar">
        <a class="pos-logo" href="{{ route('dashboard') }}"><span></span>LeanTech <small>POS</small></a>
        <nav class="pos-nav" aria-label="Management">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview</a>
            <a class="{{ request()->routeIs('sales.create') ? 'active' : '' }}" href="{{ route('sales.create') }}">Record sale</a>
            <a class="{{ request()->routeIs('sales.index') ? 'active' : '' }}" href="{{ route('sales.index') }}">Sales history</a>
            <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
            <a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
            <a class="{{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">Staff</a>
        </nav>
        <div class="pos-user">
            <div class="avatar">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="">
                @else
                    {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                @endif
            </div>
            <div><strong>{{ auth()->user()->full_name }}</strong><span>{{ '@'.auth()->user()->username }}</span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-button" title="Sign out" aria-label="Sign out">&#8594;</button></form>
        </div>
    </aside>
    <main class="pos-main">
        <header class="pos-header">
            <div><p class="pos-kicker">LEANTECH / OPERATIONS</p><h1>@yield('title', 'Dashboard')</h1></div>
            @yield('header-action')
        </header>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-error"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
