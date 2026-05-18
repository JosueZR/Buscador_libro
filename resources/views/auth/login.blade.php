<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión – BookFinder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-wrapper" id="login-wrapper">
    <div class="auth-card fade-up" id="login-card">

        {{-- Logo --}}
        <div class="auth-logo">
            <a href="{{ route('home') }}" id="login-logo" style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#f59e0b;">
                Book<span style="color:#f1f5f9;">Finder</span>
            </a>
        </div>

        <h1 class="auth-title" id="login-title">Bienvenido de nuevo</h1>
        <p class="auth-sub">Ingresa a tu cuenta para continuar</p>

        {{-- Session flash --}}
        @if(session('success'))
            <div class="alert alert-success" id="login-success">✓ {{ session('success') }}</div>
        @endif

        {{-- Errors --}}
        @if($errors->any())
            <div class="alert alert-error" id="login-errors">
                @foreach($errors->all() as $error)
                    <div>✗ {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('auth.login.post') }}" method="POST" id="login-form" novalidate>
            @csrf

            <div style="display:flex;flex-direction:column;gap:1rem;">

                <div class="form-group">
                    <label for="login-email" class="form-label">Correo electrónico</label>
                    <input
                        type="email"
                        name="email"
                        id="login-email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="login-password" class="form-label">Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        id="login-password"
                        class="form-control"
                        placeholder="Tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <div style="display:flex;align-items:center;gap:.5rem;">
                    <input type="checkbox" name="remember" id="login-remember" value="1">
                    <label for="login-remember" style="font-size:.85rem;color:var(--text-muted);cursor:pointer;">
                        Recordarme
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" id="login-submit-btn"
                        style="width:100%;justify-content:center;margin-top:.5rem;">
                    Iniciar sesión →
                </button>
            </div>
        </form>

        <div class="auth-divider"></div>

        <p class="auth-footer">
            ¿No tienes cuenta?
            <a href="{{ route('auth.register') }}" id="login-register-link">Regístrate gratis</a>
        </p>
    </div>
</div>
</body>
</html>
