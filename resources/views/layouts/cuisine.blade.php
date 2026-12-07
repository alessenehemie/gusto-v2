<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Écran Cuisine') — GUSTO</title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('gusto_cuisine_theme') || 'dark';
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
            --gusto-bg: #11100e;
            --gusto-surface: #1b1916;
            --gusto-surface-2: #25221d;
            --gusto-topbar-bg: rgba(17, 16, 14, 0.96);
            --gusto-footer-bg: rgba(17, 16, 14, 0.92);
            --gusto-main-overlay: linear-gradient(180deg, rgba(17, 16, 14, 0.65) 0%, rgba(17, 16, 14, 0.78) 55%, rgba(17, 16, 14, 0.88) 100%);
            --gusto-cream: #faf5ec;
            --gusto-ink: #f8f4ec;
            --gusto-muted: #b8afa3;
            --gusto-border: rgba(250, 245, 236, 0.14);
            --gusto-accent: #e64a19;
            --gusto-gold: #f2b138;
            --gusto-ok: #2ea043;
            --gusto-warn: #d97706;
            --gusto-hero-bg: url("{{ asset('front/assets/images/hero.jpg') }}");
        }

        html[data-theme="light"] {
            --gusto-bg: #f4efe6;
            --gusto-surface: #ffffff;
            --gusto-surface-2: #efe9de;
            --gusto-topbar-bg: rgba(251, 248, 242, 0.95);
            --gusto-footer-bg: rgba(251, 248, 242, 0.92);
            --gusto-main-overlay: linear-gradient(180deg, rgba(244, 239, 230, 0.82) 0%, rgba(244, 239, 230, 0.9) 55%, rgba(244, 239, 230, 0.96) 100%);
            --gusto-cream: #1f1a16;
            --gusto-ink: #1c1815;
            --gusto-muted: #665d53;
            --gusto-border: rgba(28, 24, 21, 0.14);
            --gusto-accent: #d84315;
            --gusto-gold: #b87900;
            --gusto-ok: #1e7e34;
            --gusto-warn: #b45309;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body.gusto-cuisine-body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--gusto-bg);
            color: var(--gusto-ink);
            display: flex;
            flex-direction: column;
            -webkit-tap-highlight-color: transparent;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* Bandeau grand écran cuisine */
        .cuisine-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
            background: var(--gusto-topbar-bg);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--gusto-border);
        }

        .cuisine-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            color: var(--gusto-ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.01em;
        }

        .cuisine-brand__badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--gusto-accent);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .cuisine-role-pill {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #fff;
            background: var(--gusto-accent);
            border: 1px solid rgba(230, 74, 25, 0.5);
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }

        .cuisine-nav {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            overflow-x: auto;
        }

        .cuisine-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-height: 46px;
            padding: 0.55rem 1rem;
            border-radius: 10px;
            color: var(--gusto-muted);
            text-decoration: none;
            font-size: 0.96rem;
            font-weight: 600;
            white-space: nowrap;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .cuisine-nav-link:hover {
            color: var(--gusto-ink);
            background: var(--gusto-surface);
        }

        .cuisine-nav-link.is-active {
            color: #fff;
            background: var(--gusto-accent);
            border-color: var(--gusto-accent);
        }

        .cuisine-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .cuisine-clock {
            font-variant-numeric: tabular-nums;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gusto-gold);
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
            padding: 0.4rem 0.85rem;
            border-radius: 10px;
        }

        .cuisine-live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--gusto-ink);
            padding: 0.4rem 0.75rem;
            border-radius: 999px;
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
        }

        .cuisine-live-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--gusto-ok);
            box-shadow: 0 0 10px rgba(46, 160, 67, 0.8);
        }

        .cuisine-btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 46px;
            padding: 0.55rem 0.95rem;
            border-radius: 10px;
            background: var(--gusto-surface);
            color: var(--gusto-ink);
            border: 1px solid var(--gusto-border);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .cuisine-btn-logout:hover {
            background: var(--gusto-surface-2);
            border-color: rgba(230, 74, 25, 0.55);
        }

        /* Composant cloche de notification */
        .gusto-bell {
            position: relative;
            display: inline-block;
        }

        .gusto-bell__btn {
            position: relative;
            min-width: 46px;
            min-height: 46px;
            padding: 0 0.75rem;
            border-radius: 10px;
            background-color: var(--gusto-surface) !important;
            color: var(--gusto-ink) !important;
            border: 1px solid var(--gusto-border) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.08rem;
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

        /* Zone grand écran pleine largeur avec fond hero */
        .cuisine-main {
            flex: 1 0 auto;
            width: 100%;
            padding: 1.25rem 1.5rem;
            background-color: var(--gusto-bg);
            background-image:
                var(--gusto-main-overlay),
                var(--gusto-hero-bg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .cuisine-flash {
            border-radius: 12px;
            padding: 0.9rem 1.2rem;
            margin-bottom: 1rem;
            font-size: 0.98rem;
            font-weight: 600;
            border: 1px solid var(--gusto-border);
            background: var(--gusto-surface);
            color: var(--gusto-ink);
        }

        .cuisine-flash--success {
            border-color: rgba(46, 160, 67, 0.5);
            background: rgba(46, 160, 67, 0.14);
        }

        .cuisine-flash--error {
            border-color: rgba(230, 74, 25, 0.6);
            background: rgba(230, 74, 25, 0.16);
        }

        .cuisine-footer {
            padding: 0.7rem 1.5rem;
            border-top: 1px solid var(--gusto-border);
            background: var(--gusto-footer-bg);
            color: var(--gusto-muted);
            font-size: 0.8rem;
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
            .cuisine-topbar {
                flex-wrap: wrap;
                padding: 0.7rem 1rem;
            }
            .cuisine-nav {
                order: 3;
                width: 100%;
            }
            .cuisine-main {
                padding: 1rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="gusto-cuisine-body">
    <header class="cuisine-topbar">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/') }}" class="cuisine-brand">
                <span class="cuisine-brand__badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span>GUSTO</span>
            </a>
            <span class="cuisine-role-pill">Cuisine</span>
        </div>

        <nav class="cuisine-nav" aria-label="Navigation cuisine">
            @if (Route::has('cuisine.commandes.index'))
                <a href="{{ route('cuisine.commandes.index') }}"
                   class="cuisine-nav-link {{ request()->routeIs('cuisine.commandes.*') ? 'is-active' : '' }}">
                    <i class="bi bi-kanban" aria-hidden="true"></i>
                    <span>Bons de préparation</span>
                </a>
            @endif

            @if (Route::has('cuisine.historique'))
                <a href="{{ route('cuisine.historique') }}"
                   class="cuisine-nav-link {{ request()->routeIs('cuisine.historique') ? 'is-active' : '' }}">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    <span>Plats envoyés</span>
                </a>
            @endif

            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="cuisine-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Tableau de bord</span>
                </a>
            @endif
        </nav>

        <div class="cuisine-actions">
            @stack('header-actions')

            @if (Route::has('notifications.index'))
                <x-notification-bell
                    :feed-url="route('notifications.index', ['destinataire' => 'cuisine'])"
                    :mark-read-url="Route::has('notifications.tout-lire') ? route('notifications.tout-lire', ['destinataire' => 'cuisine']) : null"
                    :poll-interval-ms="3000"
                />
            @endif

            <button type="button"
                    id="gustoCuisineThemeToggle"
                    class="cuisine-btn-logout"
                    title="Basculer mode jour / mode nuit"
                    aria-pressed="false">
                <i class="bi bi-sun-fill" id="gustoCuisineThemeIcon" aria-hidden="true"></i>
                <span class="d-none d-xl-inline" id="gustoCuisineThemeLabel">Mode jour</span>
            </button>

            <div class="cuisine-clock" id="gusto-cuisine-clock" aria-label="Heure actuelle">
                {{ now()->timezone('Africa/Abidjan')->format('H:i:s') }}
            </div>

            <div class="cuisine-live-indicator" title="Actualisation automatique < 3s">
                <span class="cuisine-live-dot" aria-hidden="true"></span>
                <span>Flux actif</span>
            </div>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="cuisine-btn-logout" title="Déconnexion poste cuisine">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <main class="cuisine-main">
        @if (session('status'))
            <div class="cuisine-flash cuisine-flash--success" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="cuisine-flash cuisine-flash--error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif
    </main>

    <footer class="cuisine-footer">
        <span>GUSTO · Poste Cuisine (KDS)</span>
        <span>Synchronisation automatique en salle</span>
    </footer>

    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        window.GustoCuisine = {
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        };

        (function () {
            const clockEl = document.getElementById('gusto-cuisine-clock');
            if (!clockEl) return;
            setInterval(() => {
                const now = new Date();
                clockEl.textContent = now.toLocaleTimeString('fr-FR', {
                    timeZone: 'Africa/Abidjan',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            }, 1000);
        })();

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('gustoCuisineThemeToggle');
            const icon = document.getElementById('gustoCuisineThemeIcon');
            const label = document.getElementById('gustoCuisineThemeLabel');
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
                    localStorage.setItem('gusto_cuisine_theme', next);
                } catch (e) {}
                syncThemeUi(next);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>