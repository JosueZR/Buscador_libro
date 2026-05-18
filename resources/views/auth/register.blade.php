<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro – BookFinder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-wrapper" id="register-wrapper">
    <div class="auth-card fade-up" id="register-card">

        {{-- Logo --}}
        <div class="auth-logo">
            <a href="{{ route('home') }}" id="register-logo" style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#f59e0b;">
                Book<span style="color:#f1f5f9;">Finder</span>
            </a>
        </div>

        <h1 class="auth-title" id="register-title">Crear cuenta</h1>
        <p class="auth-sub">Únete y organiza tu lectura</p>

        {{-- Errors --}}
        @if($errors->any())
            <div class="alert alert-error" id="register-errors">
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach($errors->all() as $error)
                        <li>✗ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('auth.register') }}" method="POST" id="register-form" novalidate>
            @csrf

            <div style="display:flex;flex-direction:column;gap:1rem;">

                <div class="form-group">
                    <label for="register-name" class="form-label">Nombre completo</label>
                    <input
                        type="text"
                        name="name"
                        id="register-name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Tu nombre"
                        required
                        autocomplete="name"
                    >
                </div>

                <div class="form-group">
                    <label for="register-email" class="form-label">Correo electrónico</label>
                    <input
                        type="email"
                        name="email"
                        id="register-email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="register-password" class="form-label">Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        id="register-password"
                        class="form-control"
                        placeholder="Mínimo 8 caracteres"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="form-group">
                    <label for="register-password-confirm" class="form-label">Confirmar contraseña</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="register-password-confirm"
                        class="form-control"
                        placeholder="Repite tu contraseña"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary" id="register-submit-btn"
                        style="width:100%;justify-content:center;margin-top:.5rem;">
                    Crear cuenta →
                </button>
            </div>
        </form>

        <div class="auth-divider"></div>

        <p class="auth-footer">
            ¿Ya tienes cuenta?
            <a href="{{ route('auth.login') }}" id="register-login-link">Iniciar sesión</a>
        </p>
    </div>
</div>
</body>
</html>
