<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Autentikasi') | OLIMFY</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/olimfy-logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/olimfy-theme.css') }}">

    @stack('styles')
</head>
<body class="olimfy-auth-page">
    <div class="mb-4 text-center">
        <a href="{{ route('home') }}" class="olimfy-brand fs-3 d-inline-flex align-items-center justify-content-center">
            <img src="{{ asset('images/olimfy-logo.jpg') }}" alt="Olimfy" height="32" class="me-2 rounded"> OLIMFY
        </a>
    </div>

    <div class="olimfy-auth-card">
        <div class="olimfy-auth-card-accent"></div>
        <div class="p-4 p-sm-4">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('home') }}" class="text-decoration-none small text-secondary">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Beranda
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
