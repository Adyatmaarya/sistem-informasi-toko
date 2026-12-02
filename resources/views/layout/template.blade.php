
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - SITOKO</title>

    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>

<body>

    <header class="admin-header">

        {{-- LOGO SITOKO --}}
        <a href="{{ Auth::check() && Auth::user()->level === 'admin' ? url('/dashboard') : (Auth::check() ? url('/barang') : route('login')) }}"
            class="admin-brand">

            <div class="brand-icon">S</div>

            <div class="brand-text">
                <span class="brand-name">SITOKO</span>
                <span class="brand-description">
                    Sistem Informasi Toko
                </span>
            </div>
        </a>

        {{-- NAVBAR --}}
        <nav class="admin-navbar">
            <ul>

                @auth

                    {{-- NAVBAR ADMIN --}}
                    @if (Auth::user()->level === 'admin')

                        <li>
                            <a href="{{ url('/dashboard') }}"
                                class="{{ request()->is('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/barang') }}"
                                class="{{ request()->is('barang*') ? 'active' : '' }}">
                                Barang
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/kategori') }}"
                                class="{{ request()->is('kategori*') ? 'active' : '' }}">
                                Kategori
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/pelanggan') }}"
                                class="{{ request()->is('pelanggan*') ? 'active' : '' }}">
                                Pelanggan
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/transaksi') }}"
                                class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                                Transaksi
                            </a>
                        </li>

                    {{-- NAVBAR USER --}}
                    @elseif (Auth::user()->level === 'user')

                        <li>
                            <a href="{{ url('/barang') }}"
                                class="{{ request()->is('barang*') ? 'active' : '' }}">
                                Barang
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/kategori') }}"
                                class="{{ request()->is('kategori*') ? 'active' : '' }}">
                                Kategori
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/pelanggan') }}"
                                class="{{ request()->is('pelanggan*') ? 'active' : '' }}">
                                Pelanggan
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/transaksi') }}"
                                class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                                Transaksi
                            </a>
                        </li>

                    @endif

                @endauth

            </ul>
        </nav>

        {{-- NOTIFIKASI DAN LOGIN / PENGGUNA --}}
        <div class="admin-header-actions">

            @auth
                @if (Auth::user()->level === 'admin')
                    @php
                        $unreadNotifications = Auth::user()->unreadNotifications;
                        $latestNotifications = Auth::user()->notifications()->latest()->take(5)->get();
                    @endphp

                    <div class="notification-wrapper">
                        <button type="button" class="notification-button" id="notificationButton"
                            aria-label="Notifikasi" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            @if ($unreadNotifications->count() > 0)
                                <span class="notification-badge">{{ $unreadNotifications->count() }}</span>
                            @endif
                        </button>

                        <div class="notification-menu" id="notificationMenu">
                            <div class="notification-header">
                                <strong>Notifikasi Login</strong>
                                <span>{{ $unreadNotifications->count() }} belum dibaca</span>
                            </div>

                            @forelse ($latestNotifications as $notification)
                                <div class="notification-item {{ $notification->read_at ? 'is-read' : 'is-unread' }}">
                                    <strong>{{ $notification->data['title'] ?? 'Notifikasi' }}</strong>
                                    <p>{{ $notification->data['message'] ?? 'Ada aktivitas login baru.' }}</p>
                                    @if (!empty($notification->data['email']))
                                        <small>{{ $notification->data['email'] }}</small>
                                    @endif
                                    <small>{{ $notification->created_at->diffForHumans() }}</small>

                                    @if (is_null($notification->read_at))
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit">Tandai sudah dibaca</button>
                                        </form>
                                    @endif
                                </div>
                            @empty
                                <div class="notification-empty">Belum ada notifikasi.</div>
                            @endforelse
                        </div>
                    </div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout-button">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="admin-login-button">Login</a>
            @endauth
        </div>

    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="admin-main">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="admin-footer">
        <p>SITOKO - Sistem Informasi Toko</p>
        <p>© 2026 SITOKO</p>
    </footer>

    <script src="{{ asset('js/sitoko.js') }}"></script>

</body>
</html>
