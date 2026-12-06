<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - SITOKO</title>

    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>

<body class="user-body">

    <header class="user-header">
        <a href="{{ route('user.beranda') }}" class="user-brand">
            <div class="user-brand-icon">S</div>
            <div>
                <span class="user-brand-name">SITOKO</span>
                <small>Belanja mudah, kebutuhan terpenuhi</small>
            </div>
        </a>

        <nav class="user-navbar">
            <a href="{{ route('user.beranda') }}"
                class="{{ request()->routeIs('user.beranda') ? 'active' : '' }}">Beranda</a>

            <a href="{{ route('user.barang') }}"
                class="{{ request()->routeIs('user.barang') ? 'active' : '' }}">Barang</a>

            <a href="{{ route('user.keranjang') }}"
                class="{{ request()->routeIs('user.keranjang*') ? 'active' : '' }}">
                Keranjang
                @if (count(session('keranjang', [])) > 0)
                    <span class="user-cart-badge">{{ count(session('keranjang', [])) }}</span>
                @endif
            </a>
        </nav>

        <div class="user-header-actions">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </header>

    <main class="user-main">
        @if (session('pesan'))
            <div class="alert-success">{{ session('pesan') }}</div>
        @endif

        @if (session('galat'))
            <div class="alert-error">{{ session('galat') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="user-footer">
        <p>SITOKO - Sistem Informasi Toko</p>
        <p>© 2026 SITOKO</p>
    </footer>

    <script src="{{ asset('js/sitoko.js') }}"></script>

</body>

</html>