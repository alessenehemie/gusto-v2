<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salle & Tables') — GUSTO</title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('gusto_serveur_theme') || 'dark';
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">

    <style>
        :root {
            --gusto-bg: #141210;
            --gusto-surface: #1e1b18;
            --gusto-surface-2: #27231f;
            --gusto-topbar-bg: rgba(20, 18, 16, 0.95);
            --gusto-footer-bg: rgba(20, 18, 16, 0.9);
            --gusto-main-overlay: linear-gradient(180deg, rgba(20, 18, 16, 0.58) 0%, rgba(20, 18, 16, 0.74) 55%, rgba(20, 18, 16, 0.86) 100%);
            --gusto-cream: #faf5ec;
            --gusto-ink: #f7f2e8;
            --gusto-muted: #b5aca0;
            --gusto-border: rgba(250, 245, 236, 0.12);
            --gusto-accent: #e64a19;
            --gusto-accent-hover: #c83b10;
            --gusto-gold: #f2b138;
            --gusto-ok: #2ea043;
            --gusto-hero-bg: url("{{ asset('front/assets/images/hero.jpg') }}");
        }

        html[data-theme="light"] {
            --gusto-bg: #f4efe6;
            --gusto-surface: #ffffff;
            --gusto-surface-2: #efe9de;
            --gusto-topbar-bg: rgba(251, 248, 242, 0.95);
            --gusto-footer-bg: rgba(251, 248, 242, 0.9);
            --gusto-main-overlay: linear-gradient(180deg, rgba(244, 239, 230, 0.8) 0%, rgba(244, 239, 230, 0.89) 55%, rgba(244, 239, 230, 0.95) 100%);
            --gusto-cream: #1f1a16;
            --gusto-ink: #1c1815;
            --gusto-muted: #665d53;
            --gusto-border: rgba(28, 24, 21, 0.14);
            --gusto-accent: #d84315;
            --gusto-accent-hover: #bf360c;
            --gusto-gold: #b87900;
            --gusto-ok: #1e7e34;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body.gusto-serveur-body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--gusto-bg);
            color: var(--gusto-ink);
            display: flex;
            flex-direction: column;
            -webkit-tap-highlight-color: transparent;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* Barre supérieure tablette */
        .serveur-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.75rem 1.25rem;
            background: var(--gusto-topbar-bg);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--gusto-border);
        }

        .serveur-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            color: var(--gusto-ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.01em;
        }

        .serveur-brand__badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--gusto-accent);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .serveur-role-pill {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--gusto-gold);
            background: rgba(242, 177, 56, 0.14);
            border: 1px solid rgba(242, 177, 56, 0.3);
            padding: 0.22rem 0.55rem;
            border-radius: 999px;
        }

        .serveur-nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
        }

        .serveur-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-height: 44px;
            padding: 0.5rem 0.95rem;
            border-radius: 10px;
            color: var(--gusto-muted);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .serveur-nav-link:hover {
            color: var(--gusto-ink);
            background: var(--gusto-surface);
        }

        .serveur-nav-link.is-active {
            color: #fff;
            background: var(--gusto-accent);
            border-color: var(--gusto-accent);
        }

        .serveur-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-shrink: 0;
        }

        .serveur-live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            color: var(--gusto-muted);
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
            white-space: nowrap;
        }

        .serveur-live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gusto-ok);
            box-shadow: 0 0 8px rgba(46, 160, 67, 0.7);
        }

        .serveur-user-meta {
            text-align: right;
            line-height: 1.2;
            white-space: nowrap;
        }

        .serveur-user-name {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gusto-ink);
        }

        .serveur-user-zone {
            display: block;
            font-size: 0.72rem;
            color: var(--gusto-muted);
        }

        .serveur-btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            min-height: 44px;
            padding: 0.5rem 0.85rem;
            border-radius: 10px;
            background: var(--gusto-surface);
            color: var(--gusto-ink);
            border: 1px solid var(--gusto-border);
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .serveur-btn-logout:hover {
            background: var(--gusto-surface-2);
            border-color: rgba(230, 74, 25, 0.5);
        }

        /* Composant cloche de notification */
        .gusto-bell {
            position: relative;
            display: inline-block;
        }

        .gusto-bell__btn {
            position: relative;
            min-width: 44px;
            min-height: 44px;
            padding: 0 0.75rem;
            border-radius: 10px;
            background-color: var(--gusto-surface) !important;
            color: var(--gusto-ink) !important;
            border: 1px solid var(--gusto-border) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .gusto-bell__btn:hover,
        .gusto-bell__btn:focus-visible {
            background-color: var(--gusto-surface-2) !important;
            border-color: rgba(230, 74, 25, 0.55) !important;
        }

        .gusto-bell__badge {
            display: none !important;
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 999px;
            background-color: var(--gusto-accent) !important;
            color: #ffffff !important;
            font-size: 0.7rem;
            font-weight: 800;
            line-height: 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
        }

        .gusto-bell__badge.is-visible {
            display: inline-block !important;
        }

        .gusto-bell__menu {
            width: 340px;
            max-width: 92vw;
            padding: 0 !important;
            margin-top: 0.5rem !important;
            z-index: 1060;
            background-color: var(--gusto-surface) !important;
            color: var(--gusto-ink) !important;
            border: 1px solid var(--gusto-border) !important;
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
            overflow: hidden;
        }

        .gusto-bell__header {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--gusto-border);
            background-color: var(--gusto-surface-2) !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .gusto-bell__title {
            font-weight: 700;
            font-size: 0.92rem;
            color: var(--gusto-ink);
            white-space: nowrap;
        }

        .gusto-bell__subcount {
            font-size: 0.76rem;
            color: var(--gusto-muted);
            white-space: nowrap;
        }

        .gusto-bell__clear {
            background: transparent !important;
            border: none !important;
            padding: 0.2rem 0.4rem !important;
            font-size: 0.76rem;
            font-weight: 700;
            color: var(--gusto-gold) !important;
            cursor: pointer;
            white-space: nowrap;
        }

        .gusto-bell__clear:hover {
            text-decoration: underline;
        }

        .gusto-bell__list {
            max-height: 300px;
            overflow-y: auto;
            background-color: var(--gusto-surface) !important;
        }

        .gusto-bell__item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--gusto-border);
        }

        .gusto-bell__item:last-child {
            border-bottom: none;
        }

        .gusto-bell__item-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--gusto-ink);
        }

        .gusto-bell__item-body {
            margin-top: 0.2rem;
            font-size: 0.82rem;
            color: var(--gusto-muted);
        }

        .gusto-bell__item-time {
            margin-top: 0.25rem;
            font-size: 0.72rem;
            color: var(--gusto-gold);
        }

        .gusto-bell__empty {
            padding: 1.25rem 1rem;
            text-align: center;
            font-size: 0.85rem;
            color: var(--gusto-muted);
        }

        /* Zone principale avec fond hero */
        .serveur-main {
            flex: 1 0 auto;
            width: 100%;
            padding: 1.25rem;
            background-color: var(--gusto-bg);
            background-image:
                var(--gusto-main-overlay),
                var(--gusto-hero-bg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .serveur-main__inner {
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .serveur-flash {
            border-radius: 12px;
            padding: 0.85rem 1.1rem;
            margin-bottom: 1rem;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid var(--gusto-border);
            background: var(--gusto-surface);
            color: var(--gusto-ink);
        }

        .serveur-flash--success {
            border-color: rgba(46, 160, 67, 0.45);
            background: rgba(46, 160, 67, 0.12);
        }

        .serveur-flash--error {
            border-color: rgba(230, 74, 25, 0.55);
            background: rgba(230, 74, 25, 0.14);
        }

        .serveur-footer {
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--gusto-border);
            background: var(--gusto-footer-bg);
            color: var(--gusto-muted);
            font-size: 0.78rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        /* Cohérence des contrôles et surfaces en mode jour */
        html[data-theme="light"] .form-control,
        html[data-theme="light"] .form-select,
        html[data-theme="light"] textarea {
            background-color: #ffffff;
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        html[data-theme="light"] .btn-outline-light {
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        html[data-theme="light"] .btn-outline-light:hover {
            background-color: var(--gusto-surface-2);
            color: var(--gusto-ink);
        }

        @media (max-width: 991.98px) {
            .serveur-user-meta {
                display: none;
            }
            .serveur-topbar {
                flex-wrap: wrap;
                padding: 0.65rem 0.9rem;
            }
            .serveur-nav {
                order: 3;
                width: 100%;
                padding-top: 0.25rem;
            }
            .serveur-main {
                padding: 0.9rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="gusto-serveur-body">
    <header class="serveur-topbar">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/') }}" class="serveur-brand">
                <span class="serveur-brand__badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span>GUSTO</span>
            </a>
            <span class="serveur-role-pill">Salle</span>
        </div>

        <nav class="serveur-nav" aria-label="Navigation serveur">
            @if (Route::has('serveur.tables.index'))
                <a href="{{ route('serveur.tables.index') }}"
                   class="serveur-nav-link {{ request()->routeIs('serveur.tables.*') ? 'is-active' : '' }}">
                    <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                    <span>Tables</span>
                </a>
            @endif

            @if (Route::has('serveur.commandes.index'))
                <a href="{{ route('serveur.commandes.index') }}"
                   class="serveur-nav-link {{ request()->routeIs('serveur.commandes.*') ? 'is-active' : '' }}">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>Commandes</span>
                </a>
            @endif

            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="serveur-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Tableau de bord</span>
                </a>
            @endif
        </nav>

        <div class="serveur-actions">
            @stack('header-actions')

            @if (Route::has('notifications.index'))
                <x-notification-bell
                    :feed-url="route('notifications.index', ['destinataire' => 'serveur'])"
                    :mark-read-url="Route::has('notifications.tout-lire') ? route('notifications.tout-lire', ['destinataire' => 'serveur']) : null"
                    :poll-interval-ms="3000"
                />
            @endif

            <button type="button"
                    id="gustoServeurThemeToggle"
                    class="serveur-btn-logout"
                    title="Basculer mode jour / mode nuit"
                    aria-pressed="false">
                <i class="bi bi-sun-fill" id="gustoServeurThemeIcon" aria-hidden="true"></i>
                <span class="d-none d-xl-inline" id="gustoServeurThemeLabel">Mode jour</span>
            </button>

            <div class="serveur-live-indicator" title="Synchronisation salle active">
                <span class="serveur-live-dot" aria-hidden="true"></span>
                <span>En direct</span>
            </div>

            @auth
                <div class="serveur-user-meta">
                    <span class="serveur-user-name">{{ auth()->user()->name }}</span>
                    <span class="serveur-user-zone">Poste salle</span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="serveur-btn-logout" title="Déconnexion">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span class="d-none d-sm-inline">Quitter</span>
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <main class="serveur-main">
        <div class="serveur-main__inner">
            @if (session('status'))
                <div class="serveur-flash serveur-flash--success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="serveur-flash serveur-flash--error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </div>
    </main>

    <footer class="serveur-footer">
        <span>GUSTO · Service en salle</span>
        <span>{{ now()->timezone('Africa/Abidjan')->format('d/m/Y') }}</span>
    </footer>

    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        window.GustoServeur = {
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        };

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('gustoServeurThemeToggle');
            const icon = document.getElementById('gustoServeurThemeIcon');
            const label = document.getElementById('gustoServeurThemeLabel');
            if (!btn) return;

            function getTheme() {
                return document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            }

            function syncThemeUi(theme) {
                const isLight = theme === 'light';
                document.documentElement.setAttribute('data-theme', theme);
                btn.setAttribute('aria-pressed', String(isLight));
                if (icon) {
                    icon.className = isLight ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
                }
                if (label) {
                    label.textContent = isLight ? 'Mode nuit' : 'Mode jour';
                }
            }

            syncThemeUi(getTheme());

            btn.addEventListener('click', function () {
                const next = getTheme() === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem('gusto_serveur_theme', next);
                } catch (e) {}
                syncThemeUi(next);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>