<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root {
            --carbon: #171717;
            --panel: #242424;
            --muted: #6f6f68;
            --off-white: #f4f4f0;
            --accent: #dfff00;
            --line: rgba(23, 23, 23, 0.12);
            --font-display: 'Barlow Condensed', sans-serif;
            --font-mono: 'Space Mono', monospace;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f5ef;
            color: var(--carbon);
            font-family: var(--font-mono);
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
        }

        .sidebar {
            background: var(--carbon);
            color: var(--off-white);
            padding: 30px 22px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 900;
            line-height: 0.86;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 32px;
        }

        .brand span { color: var(--accent); }

        .nav-label {
            color: #a7a7a0;
            font-size: 0.75rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin: 22px 0 10px;
        }

        .side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 42px;
            color: var(--off-white);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px 12px;
            margin-bottom: 8px;
            text-decoration: none;
            font-size: 0.86rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .side-link:hover,
        .side-link.active {
            color: var(--carbon);
            background: var(--accent);
            text-decoration: none;
        }

        .content {
            padding: 34px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: flex-start;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        h1 {
            font-family: var(--font-display);
            font-size: clamp(3rem, 8vw, 5.6rem);
            line-height: 0.84;
            text-transform: uppercase;
            margin: 0;
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            padding: 22px;
            box-shadow: 0 18px 55px rgba(23, 23, 23, 0.08);
        }

        .btn-accent {
            background: var(--accent);
            color: var(--carbon);
            border: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .table th {
            background: var(--carbon);
            color: var(--off-white);
            border-color: var(--carbon);
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
        }

        .form-control {
            min-height: 46px;
            border-radius: 0;
            font-family: var(--font-mono);
        }

        label {
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .date-field-group { position: relative; }
        .date-field-group .form-control { padding-right: 44px; }
        .date-field-group .date-picker-button {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; color: var(--carbon);
            font-size: 1.1rem; cursor: pointer; padding: 4px;
        }
        .date-field-group .date-picker-button:hover { color: var(--accent); }

        @media print {
            .sidebar, .topbar .btn { display: none; }
            .app-shell { display: block; }
            .content { padding: 0; }
            .panel { box-shadow: none; border: 0; }
        }

        @media (max-width: 860px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar { position: static; height: auto; }
            .content { padding: 24px; }
            .topbar { flex-direction: column; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Depot Telur <span>36</span></div>
        <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard <i class="fa fa-home"></i></a>
        <div class="nav-label">Master</div>
        <a class="side-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}">Barang <i class="fa fa-angle-right"></i></a>
        <a class="side-link {{ request()->routeIs('admin.customer.*') ? 'active' : '' }}" href="{{ route('admin.customer.index') }}">Customer <i class="fa fa-angle-right"></i></a>
        <a class="side-link {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}" href="{{ route('admin.petugas.index') }}">Petugas <i class="fa fa-angle-right"></i></a>
        <a class="side-link {{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}" href="{{ route('admin.supplier.index') }}">Supplier <i class="fa fa-angle-right"></i></a>
        <div class="nav-label">Transaksi</div>
        <a class="side-link {{ request()->routeIs('admin.nota.*') ? 'active' : '' }}" href="{{ route('admin.nota.index') }}">Nota <i class="fa fa-angle-right"></i></a>
        <a class="side-link {{ request()->routeIs('admin.faktur.*') ? 'active' : '' }}" href="{{ route('admin.faktur.index') }}">Faktur <i class="fa fa-angle-right"></i></a>
        <a class="side-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">Pesanan Customer <i class="fa fa-angle-right"></i></a>
        <div class="nav-label">Laporan</div>
        <a class="side-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.laba-rugi') }}">Laba Rugi <i class="fa fa-line-chart"></i></a>
        <div class="nav-label">Akun</div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="side-link" style="width:100%;cursor:pointer;background:none;">Keluar <i class="fa fa-sign-out"></i></button>
        </form>
    </aside>
    <main class="content">
        <div class="topbar">
            <div>
                <p class="eyebrow">@yield('eyebrow', 'Admin')</p>
                <h1>@yield('title')</h1>
            </div>
            <a class="btn btn-dark" href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
