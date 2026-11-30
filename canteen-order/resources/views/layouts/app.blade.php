<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Canteen Order System')</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Canteen Order System
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link"
                href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link"
                href="{{ route('categories.index') }}">Categories</a></li>
            <li class="nav-item"><a class="nav-link"
                href="{{ route('menu-items.index') }}">Menu Items</a></li>
            <li class="nav-item"><a class="nav-link"
                href="{{ route('customers.index') }}">Customers</a></li>
            <li class="nav-item"><a class="nav-link"
                href="{{ route('orders.index') }}">Orders</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>
@endauth

<div class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
