<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OLIMFY')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/olimfy-logo.jpg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/olimfy-theme.css') }}">

    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')

    <div class="olimfy-shell">
        <aside class="olimfy-sidebar d-none d-lg-block" aria-label="Menu navigasi">
            @include('layouts.partials.sidebar')
        </aside>

        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="olimfySidebarOffcanvas" aria-labelledby="olimfySidebarOffcanvasLabel" style="width: 270px;">
            <div class="offcanvas-header border-bottom">
                <a href="{{ route('home') }}" class="olimfy-brand fs-5 d-inline-flex align-items-center" id="olimfySidebarOffcanvasLabel">
                    <img src="{{ asset('images/olimfy-logo.jpg') }}" alt="Olimfy" height="24" class="me-2 rounded"> OLIMFY
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body px-2 py-3">
                @include('layouts.partials.sidebar')
            </div>
        </div>

        <div class="olimfy-main">
            <main class="olimfy-content">
                <div class="container-fluid px-0">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
