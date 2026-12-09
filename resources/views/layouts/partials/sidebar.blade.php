<div class="olimfy-sidebar-section">
    {{ Auth::user()?->hasRole('penyelenggara') ? 'Panel Penyelenggara' : 'Panel Peserta' }}
</div>

<nav aria-label="Navigasi utama">
    <ul class="nav flex-column olimfy-sidebar-nav">
        @if (Auth::user()?->hasRole('penyelenggara'))
            @include('layouts.partials.sidebar-penyelenggara')
        @elseif (Auth::user()?->hasRole('peserta'))
            @include('layouts.partials.sidebar-peserta')
        @endif
    </ul>
</nav>
