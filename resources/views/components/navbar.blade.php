@props(['username' => 'Admin'])

<div class="sidebar">
    <div class="sidebar-brand">
        <h5>☕ Kopi Nusantara</h5>
        <small>Manajemen Biji Kopi</small>
    </div>

    <nav class="mt-3 flex-grow-1">
        <a href="{{ route('dashboard', ['username' => $username]) }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('pengelolaan', ['username' => $username]) }}"
           class="nav-link {{ request()->routeIs('pengelolaan') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Pengelolaan Produk
        </a>
        <a href="{{ route('profile', ['username' => $username]) }}"
           class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person"></i> Profile
        </a>
    </nav>

    <div style="padding: 1rem 1.2rem; border-top: 1px solid rgba(255,255,255,0.1);">
        <a href="{{ route('login') }}" class="nav-link" style="margin: 0; padding: 0.5rem 0.8rem;">
            <i class="bi bi-box-arrow-left"></i> Keluar
        </a>
    </div>
</div>
