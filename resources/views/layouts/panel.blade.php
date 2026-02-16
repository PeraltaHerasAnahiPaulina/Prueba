<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Administrativo')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('panel.css') }}">
        <script src="{{ asset('panel.js') }}" defer></script>
    @endif
</head>
<body class="panel-body">
    <div class="panel-bg-shape panel-bg-shape-a"></div>
    <div class="panel-bg-shape panel-bg-shape-b"></div>
    <div class="panel-shell">
        <aside class="panel-sidebar" data-sidebar>
            <div class="panel-brand">
                <span class="panel-brand-dot"></span>
                <span>Prueba maestros alumnos materias</span>
            </div>
            <nav class="panel-nav">
                <a href="{{ route('inicio') }}" class="panel-nav-link {{ request()->routeIs('inicio') ? 'is-active' : '' }}">
                    <svg class="icon icon-nav" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M3 10.5 12 3l9 7.5v9a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 19.5v-9Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M9 21v-5.5A1.5 1.5 0 0 1 10.5 14h3a1.5 1.5 0 0 1 1.5 1.5V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>Inicio</span>
                </a>
                <a href="{{ route('alumnos.index') }}" class="panel-nav-link {{ request()->routeIs('alumnos.*') ? 'is-active' : '' }}">
                    <svg class="icon icon-nav" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M16 19a4 4 0 0 0-8 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="12" cy="9" r="3.5" stroke="currentColor" stroke-width="2"/>
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v13A2.5 2.5 0 0 1 17.5 21h-11A2.5 2.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <span>Alumnos</span>
                </a>
                <a href="{{ route('maestros.index') }}" class="panel-nav-link {{ request()->routeIs('maestros.*') ? 'is-active' : '' }}">
                    <svg class="icon icon-nav" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7.5L12 4l8 3.5-8 3.5-8-3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M8 10.5V14c0 2 2.2 3.5 4 3.5s4-1.5 4-3.5v-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M20 10v5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>Maestros</span>
                </a>
                <a href="{{ route('materias.index') }}" class="panel-nav-link {{ request()->routeIs('materias.*') ? 'is-active' : '' }}">
                    <svg class="icon icon-nav" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M5 4.5A1.5 1.5 0 0 1 6.5 3h11A1.5 1.5 0 0 1 19 4.5v15a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19.5v-15Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M9 7h6M9 11h6M9 15h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>Materias</span>
                </a>
            </nav>
        </aside>

        <div class="panel-main">
            <header class="panel-topbar">
                <button type="button" class="panel-menu-btn" data-sidebar-toggle aria-label="Abrir menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div>
                    <h1 class="panel-title">@yield('page_title', 'Panel')</h1>
                    <p class="panel-subtitle">@yield('page_subtitle', 'Gestion administrativa')</p>
                </div>
            </header>

            @if (session('ok'))
                <div class="alert-ok">{{ session('ok') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Hay errores en el formulario.</strong>
                </div>
            @endif

            <main>
                @yield('content')
            </main>
        </div>
    </div>

    <button class="panel-overlay" data-sidebar-overlay aria-label="Cerrar menu"></button>
</body>
</html>
