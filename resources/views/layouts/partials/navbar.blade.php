<nav class="navbar navbar-expand olimfy-navbar sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#olimfySidebarOffcanvas" aria-controls="olimfySidebarOffcanvas" aria-label="Buka menu navigasi">
                <i class="bi bi-list fs-5" aria-hidden="true"></i>
            </button>
            <a href="{{ route('home') }}" class="navbar-brand fs-5 mb-0 d-inline-flex align-items-center">
                <img src="{{ asset('images/olimfy-logo.jpg') }}" alt="Olimfy" height="26" class="me-2 rounded"> OLIMFY
            </a>
            <a href="{{ route('explore') }}" class="nav-link d-none d-md-inline-flex align-items-center ms-2 small">
                <i class="bi bi-compass me-1" aria-hidden="true"></i> Jelajah Lomba
            </a>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <span class="olimfy-user-pill d-none d-sm-inline-flex">
                <i class="bi bi-person-circle text-primary" aria-hidden="true"></i>
                <span>{{ Auth::user()?->name ?? 'Tamu' }}</span>
                @if (Auth::user()?->hasRole('penyelenggara'))
                    <span class="olimfy-role-badge">Penyelenggara</span>
                @elseif (Auth::user()?->hasRole('peserta'))
                    <span class="olimfy-role-badge">Peserta</span>
                @endif
            </span>

            <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>
        </div>
    </div>
</nav>
