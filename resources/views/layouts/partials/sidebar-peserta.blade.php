<li class="nav-item">
    <a href="{{ url('peserta/dashboard') }}"
       class="nav-link {{ request()->is('peserta/dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('explore') }}"
       class="nav-link {{ request()->is('explore*') ? 'active' : '' }}">
        <i class="bi bi-search" aria-hidden="true"></i>
        <span>Jelajah Lomba</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('peserta/pendaftaran') }}"
       class="nav-link {{ request()->is('peserta/pendaftaran*', 'peserta/daftar*', 'peserta/invoice*') ? 'active' : '' }}">
        <i class="bi bi-journal-check" aria-hidden="true"></i>
        <span>Pendaftaran Saya</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('peserta/pembatalan') }}"
       class="nav-link {{ request()->is('peserta/pembatalan*') ? 'active' : '' }}">
        <i class="bi bi-x-circle" aria-hidden="true"></i>
        <span>Pengajuan Pembatalan</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('peserta/submission') }}"
       class="nav-link {{ request()->is('peserta/submission*') ? 'active' : '' }}">
        <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
        <span>Pengumpulan Karya</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('peserta/bookmarks') }}"
       class="nav-link {{ request()->is('peserta/bookmarks*') ? 'active' : '' }}">
        <i class="bi bi-bookmark-heart" aria-hidden="true"></i>
        <span>Kompetisi Disimpan</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('peserta/profil') }}"
       class="nav-link {{ request()->is('peserta/profil*') ? 'active' : '' }}">
        <i class="bi bi-person-gear" aria-hidden="true"></i>
        <span>Profil Akun</span>
    </a>
</li>
