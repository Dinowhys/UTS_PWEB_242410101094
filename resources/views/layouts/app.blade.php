<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kopi Nusantara')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --kopi-gelap:  #2C1A0E;
            --kopi-medium: #6B3A2A;
            --kopi-light:  #C8956C;
            --kopi-cream:  #F5EFE6;
            --kopi-accent: #E8B87A;
        }

        body {
            background-color: var(--kopi-cream);
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--kopi-gelap);
            width: 240px;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h5 {
            color: var(--kopi-accent);
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.45);
            font-size: 0.75rem;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.65);
            padding: 0.7rem 1.2rem;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--kopi-medium);
            color: #fff;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }

        .main-content {
            margin-left: 240px;
            padding: 0;
        }

        .topbar {
            background: #fff;
            padding: 0.85rem 1.5rem;
            border-bottom: 1px solid #e8ddd5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--kopi-gelap);
            margin: 0;
        }

        .topbar .user-badge {
            background: var(--kopi-cream);
            border: 1px solid #e0d4c5;
            border-radius: 50px;
            padding: 0.3rem 0.85rem;
            font-size: 0.82rem;
            color: var(--kopi-medium);
            font-weight: 600;
        }

        .content-area {
            padding: 1.5rem;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- Sidebar --}}
<x-navbar :username="$username ?? 'Admin'" />

{{-- Main Content --}}
<div class="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <h6 class="page-title">☕ @yield('page-title', 'Kopi Nusantara')</h6>
        <span class="user-badge"><i class="bi bi-person-circle me-1"></i>{{ $username ?? 'Admin' }}</span>
    </div>

    <div class="content-area">
        @yield('content')
    </div>

    {{-- Footer --}}
    <x-footer />
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
