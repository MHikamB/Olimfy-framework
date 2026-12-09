<li class="nav-item">
    <a href="{{ url('penyelenggara/dashboard') }}"
       class="nav-link {{ request()->is('penyelenggara/dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/lomba') }}"
       class="nav-link {{ request()->is('penyelenggara/lomba*') ? 'active' : '' }}">
        <i class="bi bi-trophy" aria-hidden="true"></i>
        <span>Manajemen Lomba</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/kategori') }}"
       class="nav-link {{ request()->is('penyelenggara/kategori*') ? 'active' : '' }}">
        <i class="bi bi-tags" aria-hidden="true"></i>
        <span>Master Kategori</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/jenjang') }}"
       class="nav-link {{ request()->is('penyelenggara/jenjang*') ? 'active' : '' }}">
        <i class="bi bi-mortarboard" aria-hidden="true"></i>
        <span>Master Jenjang</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/validasi') }}"
       class="nav-link {{ request()->is('penyelenggara/validasi*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-check" aria-hidden="true"></i>
        <span>Validasi Berkas</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/pembatalan') }}"
       class="nav-link {{ request()->is('penyelenggara/pembatalan*') ? 'active' : '' }}">
        <i class="bi bi-x-octagon" aria-hidden="true"></i>
        <span>Pembatalan Peserta</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/submission') }}"
       class="nav-link {{ request()->is('penyelenggara/submission*') ? 'active' : '' }}">
        <i class="bi bi-award" aria-hidden="true"></i>
        <span>Penilaian Karya</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ url('penyelenggara/laporan') }}"
       class="nav-link {{ request()->is('penyelenggara/laporan*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
        <span>Laporan Rekap</span>
    </a>
</li>
