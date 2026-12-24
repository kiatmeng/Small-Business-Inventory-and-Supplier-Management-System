<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | StockFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f5f9; color: #0f1a30; }
        .navbar { background: #1f2a3c; }
        .navbar-brand { font-weight: 800; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('suppliers.index') }}">StockFlow</a>
        <span class="navbar-text">Supplier Management (Laravel MVC)</span>
    </div>
</nav>
<main class="container pb-4">
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
