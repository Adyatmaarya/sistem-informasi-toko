<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi | SITOKO</title>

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
                    <h1>Register</h1>
                    <p>Buat akun untuk mulai menggunakan SITOKO.</p>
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

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf

                        <div class="auth-form-group">
                            <label for="name">Nama</label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                required
                                autofocus
                            >
                        </div>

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
                            >
                        </div>

                        <div class="auth-form-group">
                            <label for="password">Password</label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Buat password"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <div class="auth-form-group">
                            <label for="password_confirmation">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <button type="submit" class="auth-button">
                            Daftar
                        </button>
                    </form>

                    <div class="auth-footer">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login</a>
                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>
