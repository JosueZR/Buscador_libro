<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BookFinder – Descubre, busca y organiza tus libros favoritos con Open Library.">
    <title>@yield('title', 'BookFinder') – Tu biblioteca digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- ── Navbar ──────────────────────────────────────────────── -->
<nav class="navbar" role="navigation" aria-label="Navegación principal">
    <a href="{{ route('home') }}" class="nav-logo" id="nav-logo">Book<span>Finder</span></a>

    <form action="{{ route('books.search') }}" method="GET" class="nav-search" role="search">
        <input
            type="search"
            name="q"
            id="nav-search-input"
            placeholder="Buscar libros…"
            value="{{ request('q') }}"
            autocomplete="off"
            aria-label="Buscar libros"
        >
        <button type="submit" aria-label="Buscar">Buscar</button>
    </form>

    <div class="nav-links">
        <a href="{{ route('home') }}"
           class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
           id="nav-home">Inicio</a>

        @auth
            <a href="{{ route('reading-list.index') }}"
               class="nav-link {{ request()->routeIs('reading-list.*') ? 'active' : '' }}"
               id="nav-my-list">Mi Lista</a>

            <div class="nav-user">
                <div class="nav-avatar" aria-hidden="true">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span>{{ Auth::user()->name }}</span>
            </div>

            <form action="{{ route('auth.logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="nav-link" id="nav-logout" style="background:none;border:none;cursor:pointer;">
                    Salir
                </button>
            </form>
        @else
            <a href="{{ route('auth.login') }}"
               class="nav-link {{ request()->routeIs('auth.login') ? 'active' : '' }}"
               id="nav-login">Iniciar sesión</a>
            <a href="{{ route('auth.register') }}"
               class="nav-btn"
               id="nav-register">Registrarse</a>
        @endauth
    </div>
</nav>

<!-- ── Flash messages ──────────────────────────────────────── -->
@if(session('success'))
    <div class="alert alert-success" style="margin: 1rem 2rem 0;" role="alert" id="flash-success">
        ✓ {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-error" style="margin: 1rem 2rem 0;" role="alert" id="flash-error">
        ✗ {{ session('error') }}
    </div>
@endif

<!-- ── Main content ────────────────────────────────────────── -->
<main id="main-content">
    @yield('content')
</main>

<!-- ── Footer ─────────────────────────────────────────────── -->
<footer class="footer">
    <p>BookFinder &copy; {{ date('Y') }} · Datos de
        <a href="https://openlibrary.org" target="_blank" rel="noopener">Open Library</a> ·
        Construido con Laravel 12
    </p>
</footer>

<script>
    // Auto-hide flash messages after 4 s
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
</script>

</body>
</html>
