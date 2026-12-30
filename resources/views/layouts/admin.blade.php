<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — GUSTO</title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('gusto_admin_theme') || 'dark';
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
            --gusto-bg: #13110f;
            --gusto-sidebar: #181512;
            --gusto-surface: #1f1b17;
            --gusto-surface-2: #28231e;
            --gusto-topbar-bg: rgba(19, 17, 15, 0.92);
            --gusto-footer-bg: rgba(19, 17, 15, 0.85);
            --gusto-shell-overlay: linear-gradient(180deg, rgba(19, 17, 15, 0.35) 0%, rgba(19, 17, 15, 0.58) 55%, rgba(19, 17, 15, 0.78) 100%);
            --gusto-cream: #faf5ec;
            --gusto-ink: #f7f2e8;
            --gusto-muted: #b4aba0;
            --gusto-border: rgba(250, 245, 236, 0.12);
            --gusto-accent: #e64a19;
            --gusto-accent-hover: #c83b10;
            --gusto-gold: #f2b138;
            --gusto-ok: #2ea043;
            --gusto-hero-bg: url("{{ asset('front/assets/images/hero.jpg') }}");
        }

        html[data-theme="light"] {
            --gusto-bg: #f4efe6;
            --gusto-sidebar: #fbf8f2;
            --gusto-surface: #ffffff;
            --gusto-surface-2: #efe9de;
            --gusto-topbar-bg: rgba(251, 248, 242, 0.92);
            --gusto-footer-bg: rgba(251, 248, 242, 0.9);
            --gusto-shell-overlay: linear-gradient(180deg, rgba(244, 239, 230, 0.78) 0%, rgba(244, 239, 230, 0.88) 55%, rgba(244, 239, 230, 0.95) 100%);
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

        body.gusto-admin-body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--gusto-bg);
            color: var(--gusto-ink);
            display: flex;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* Barre latérale ordinateur */
        .admin-sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--gusto-sidebar);
            border-right: 1px solid var(--gusto-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .admin-sidebar__top {
            padding: 1.25rem 1.15rem;
            border-bottom: 1px solid var(--gusto-border);
        }

        .admin-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            color: var(--gusto-ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: -0.01em;
        }

        .admin-brand__badge {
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

        .admin-role-label {
            display: inline-block;
            margin-top: 0.65rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--gusto-gold);
            background: rgba(242, 177, 56, 0.14);
            border: 1px solid rgba(242, 177, 56, 0.3);
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
        }

        .admin-nav {
            padding: 1rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        /* Grands titres de rubrique vs sous-éléments / liens */
        .admin-nav-section {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gusto-gold);
            margin-top: 0.65rem;
            padding: 0.7rem 0.65rem 0.25rem;
            border-top: 1px solid var(--gusto-border);
        }

        .admin-nav-section:first-child {
            margin-top: 0;
            padding-top: 0.2rem;
            border-top: none;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-height: 44px;
            padding: 0.55rem 0.75rem 0.55rem 1.05rem;
            border-radius: 10px;
            color: var(--gusto-ink);
            opacity: 0.88;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease, opacity 0.15s ease;
        }

        .admin-nav-link:hover {
            opacity: 1;
            color: var(--gusto-ink);
            background: var(--gusto-surface-2);
        }

        .admin-nav-link.is-active {
            opacity: 1;
            font-weight: 700;
            color: #fff;
            background: var(--gusto-accent);
        }

        .admin-sidebar__bottom {
            padding: 1rem 1.15rem;
            border-top: 1px solid var(--gusto-border);
            font-size: 0.78rem;
            color: var(--gusto-muted);
        }

        /* Colonne principale */
        .admin-shell {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
            position: relative;
            background-color: var(--gusto-bg);
            background-image:
                var(--gusto-shell-overlay),
                var(--gusto-hero-bg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.8rem 1.5rem;
            background: var(--gusto-topbar-bg);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--gusto-border);
        }

        .admin-page-title {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--gusto-ink);
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-user-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
            font-size: 0.84rem;
            color: var(--gusto-ink);
        }

        .admin-btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            min-height: 40px;
            padding: 0.45rem 0.85rem;
            border-radius: 10px;
            background: var(--gusto-surface);
            color: var(--gusto-ink);
            border: 1px solid var(--gusto-border);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .admin-btn-logout:hover {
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
            min-width: 42px;
            min-height: 40px;
            padding: 0 0.7rem;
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

        .admin-main {
            flex: 1 0 auto;
            padding: 1.5rem;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto;
        }

        .admin-main h1,
        .admin-main .h1,
        .admin-main .h2,
        .admin-main .h3 {
            font-weight: 800;
            color: var(--gusto-ink);
        }

        .admin-main .h4,
        .admin-main .h5,
        .admin-main .card-header {
            font-weight: 700;
            color: var(--gusto-ink);
        }

        .admin-flash {
            border-radius: 12px;
            padding: 0.85rem 1.15rem;
            margin-bottom: 1.1rem;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid var(--gusto-border);
            background: var(--gusto-surface);
            color: var(--gusto-ink);
        }

        .admin-flash--success {
            border-color: rgba(46, 160, 67, 0.45);
            background: rgba(46, 160, 67, 0.12);
        }

        .admin-flash--error {
            border-color: rgba(230, 74, 25, 0.55);
            background: rgba(230, 74, 25, 0.14);
        }

        .admin-footer {
            padding: 0.75rem 1.5rem;
            border-top: 1px solid var(--gusto-border);
            background: var(--gusto-footer-bg);
            color: var(--gusto-muted);
            font-size: 0.78rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        /* Cohérence des cartes, tableaux et contrôles en mode sombre et mode jour */
        .admin-main .card,
        .admin-main .table {
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        .admin-main .card {
            background-color: var(--gusto-surface);
        }

        .admin-main .card-header {
            background-color: var(--gusto-surface-2);
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        .admin-main .table > :not(caption) > * > * {
            background-color: transparent;
            color: var(--gusto-ink);
            border-bottom-color: var(--gusto-border);
        }

        .admin-main .form-control,
        .admin-main .form-select,
        .admin-main textarea {
            background-color: var(--gusto-surface-2);
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        html[data-theme="light"] .admin-main .form-control,
        html[data-theme="light"] .admin-main .form-select,
        html[data-theme="light"] .admin-main textarea {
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

        html[data-theme="light"] .modal-content {
            background-color: var(--gusto-surface);
            color: var(--gusto-ink);
            border-color: var(--gusto-border);
        }

        @media (max-width: 991.98px) {
            body.gusto-admin-body {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid var(--gusto-border);
            }
            .admin-nav {
                flex-direction: row;
                align-items: center;
                overflow-x: auto;
                padding: 0.6rem 0.85rem;
                gap: 0.4rem;
            }
            .admin-nav-section {
                display: inline-flex;
                align-items: center;
                white-space: nowrap;
                margin-top: 0;
                padding: 0.3rem 0.55rem;
                border-top: none;
                border-left: 2px solid var(--gusto-gold);
                font-size: 0.72rem;
            }
            .admin-nav-link {
                white-space: nowrap;
                min-height: 36px;
                padding: 0.4rem 0.65rem;
                font-size: 0.82rem;
            }
            .admin-sidebar__bottom {
                display: none;
            }
            .admin-main {
                padding: 0.85rem;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="gusto-admin-body">
    <aside class="admin-sidebar" aria-label="Navigation administration">
        <div>
            <div class="admin-sidebar__top">
                <a href="{{ url('/') }}" class="admin-brand">
                    <span class="admin-brand__badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                    <span>GUSTO</span>
                </a>
                <div>
                    <span class="admin-role-label">Administration</span>
                </div>
            </div>

            <nav class="admin-nav">
                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}"
                       class="admin-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>
                        <span>Tableau de bord</span>
                    </a>
                @endif

                <div class="admin-nav-section">Menu &amp; Catalogue</div>

                @if (Route::has('admin.categories.index'))
                    <a href="{{ route('admin.categories.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                        <i class="bi bi-tags" aria-hidden="true"></i>
                        <span>Catégories</span>
                    </a>
                @endif

                @if (Route::has('admin.plats.index'))
                    <a href="{{ route('admin.plats.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.plats.*') ? 'is-active' : '' }}">
                        <i class="bi bi-egg-fried" aria-hidden="true"></i>
                        <span>Plats</span>
                    </a>
                @endif

                <div class="admin-nav-section">Stocks &amp; Recettes</div>

                @if (Route::has('admin.stocks.index'))
                    <a href="{{ route('admin.stocks.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.stocks.*', 'admin.ingredients.*', 'admin.plats.recettes.*', 'admin.recettes.*') ? 'is-active' : '' }}">
                        <i class="bi bi-box-seam" aria-hidden="true"></i>
                        <span>Stocks &amp; Recettes</span>
                    </a>
                @endif

                <div class="admin-nav-section">Salle &amp; QR Codes</div>

                @if (Route::has('admin.tables.index'))
                    <a href="{{ route('admin.tables.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.tables.*') ? 'is-active' : '' }}">
                        <i class="bi bi-qr-code" aria-hidden="true"></i>
                        <span>Tables &amp; QR</span>
                    </a>
                @endif

                @if (Route::has('admin.commandes.index'))
                    <a href="{{ route('admin.commandes.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.commandes.*') ? 'is-active' : '' }}">
                        <i class="bi bi-receipt-cutoff" aria-hidden="true"></i>
                        <span>Commandes</span>
                    </a>
                @endif

                <div class="admin-nav-section">Équipe &amp; Accès</div>

                @if (Route::has('admin.comptes.index'))
                    <a href="{{ route('admin.comptes.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.comptes.*') ? 'is-active' : '' }}">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <span>Comptes</span>
                    </a>
                @endif

                <div class="admin-nav-section">Système</div>

                @if (Route::has('admin.audit.index'))
                    <a href="{{ route('admin.audit.index') }}"
                       class="admin-nav-link {{ request()->routeIs('admin.audit.*') ? 'is-active' : '' }}">
                        <i class="bi bi-journal-text" aria-hidden="true"></i>
                        <span>Journal d'audit</span>
                    </a>
                @endif
            </nav>
        </div>
    </aside>

    <div class="admin-shell">
        <header class="admin-topbar">
            <h1 class="admin-page-title">@yield('title', 'Administration')</h1>

            <div class="admin-topbar-right">
                @stack('header-actions')

                @if (Route::has('notifications.index'))
                    <x-notification-bell
                        :feed-url="route('notifications.index', ['destinataire' => 'admin'])"
                        :mark-read-url="Route::has('notifications.tout-lire') ? route('notifications.tout-lire', ['destinataire' => 'admin']) : null"
                        :poll-interval-ms="5000"
                    />
                @endif

                <button type="button"
                        id="gustoThemeToggle"
                        class="admin-btn-logout"
                        title="Basculer mode jour / mode nuit"
                        aria-pressed="false">
                    <i class="bi bi-sun-fill" id="gustoThemeIcon" aria-hidden="true"></i>
                    <span class="d-none d-md-inline" id="gustoThemeLabel">Mode jour</span>
                </button>

                @auth
                    <div class="admin-user-chip">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="admin-btn-logout" title="Déconnexion">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline">Déconnexion</span>
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="admin-main">
            @if (session('status'))
                <div class="admin-flash admin-flash--success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="admin-flash admin-flash--error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>

        <footer class="admin-footer">
            <span>GUSTO · Gestion du restaurant</span>
            <span>Abidjan, Côte d'Ivoire</span>
        </footer>
    </div>

    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        window.GustoAdmin = {
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        };

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('gustoThemeToggle');
            const icon = document.getElementById('gustoThemeIcon');
            const label = document.getElementById('gustoThemeLabel');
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
                    localStorage.setItem('gusto_admin_theme', next);
                } catch (e) {}
                syncThemeUi(next);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>