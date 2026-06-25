<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer') - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('customer-style.css') }}">
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="{{ route('customer.dashboard') }}">Depot Telur <span>36</span></a>
        <button class="sidebar-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-sidebar-toggle>
            <span aria-hidden="true"></span>
        </button>
        <a class="side-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a>
        <a class="side-link {{ request()->routeIs('customer.pesanan.create') ? 'active' : '' }}" href="{{ route('customer.pesanan.create') }}">Buat Pesanan</a>
        <a class="side-link {{ request()->routeIs('customer.pesanan.index') || request()->routeIs('customer.pesanan.show') ? 'active' : '' }}" href="{{ route('customer.pesanan.index') }}">Riwayat Pesanan</a>
        <a class="side-link" href="{{ route('landing') }}">Beranda</a>
        <a class="side-link" href="{{ route('logout') }}">Keluar</a>
    </aside>
    <main class="content">
        @if(session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p class="alert">{{ session('error') }}</p>
        @endif
        @yield('content')
    </main>
    <script src="{{ asset('customer-menu.js') }}"></script>
    @stack('scripts')
</body>
</html>
