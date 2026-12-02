<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SITOKO</title>

    <link rel="stylesheet" href="{{ asset('css/sitoko.css') }}">
</head>
<body>

    <main class="auth-page">
        <div class="auth-wrapper">
            <div class="auth-card">
                <div class="auth-card-header">
                    <div class="brand-text">
                        <span class="brand-name">SITOKO</span>
                    </div>
                    <h1>Login</h1>
                    <p>Masuk untuk mengelola data barang.</p>
                </div>

                <div class="auth-card-body">

                    @if ($errors->any())
                        <div class="alert-error auth-error">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="auth-form-group">
                            <label for="email">Email</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>

                        <div class="auth-form-group">
                            <label for="password">Password</label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <div class="auth-remember">
                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                value="1"
                            >

                            <label for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="auth-button">
                            Login
                        </button>
                    </form>

                    <div class="auth-footer">
                        Belum punya akun?
                        <a href="{{ route('register') }}">Daftar</a>
                    </div>

                    <a href="{{ route('google.redirect') }}" class="google-login-btn">
                        <svg class="google-logo" viewBox="0 0 48 48">
                            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.46 13.72 17.74 9.5 24 9.5z"/>
                            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.72 7.18l7.98 6.19c4.66-4.31 7.78-10.65 7.78-17.84z"/>
                            <path fill="#FBBC05" d="M10.54 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"/>
                            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.81l-7.98-6.19c-2.21 1.48-5.04 2.35-7.92 2.35-6.26 0-11.54-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        </svg>

                        <span>Sign in with Google</span>
                    </a>
                </div>
            </div>

        </div>
    </main>

</body>
</html>
