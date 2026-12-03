<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Menu — GUSTO')</title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('gusto_client_theme') || 'dark';
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">

    <style>
        :root {
            --gusto-client-bg: #141210;
            --gusto-client-ink: #f7f2e8;
            --gusto-client-muted: #c9bfb2;
            --gusto-client-hero-overlay: linear-gradient(
                180deg,
                rgba(16, 14, 12, 0.64) 0%,
                rgba(16, 14, 12, 0.72) 55%,
                rgba(16, 14, 12, 0.80) 100%
            );
            --gusto-client-surface: rgba(30, 27, 24, 0.90);
            --gusto-client-pill-bg: rgba(242, 177, 56, 0.16);
            --gusto-client-pill-border: rgba(242, 177, 56, 0.35);
            --gusto-client-pill-ink: #f2b138;
            --gusto-client-btn-bg: #1e1b18;
            --gusto-client-btn-ink: #f7f2e8;
            --gusto-client-btn-border: rgba(250, 245, 236, 0.18);
        }

        html[data-theme="light"] {
            --gusto-client-bg: #fbf6ed;
            --gusto-client-ink: #1c1815;
            --gusto-client-muted: #5e554b;
            --gusto-client-hero-overlay: linear-gradient(
                180deg,
                rgba(255, 250, 242, 0.84) 0%,
                rgba(255, 250, 242, 0.90) 55%,
                rgba(255, 250, 242, 0.95) 100%
            );
            --gusto-client-surface: rgba(255, 255, 255, 0.94);
            --gusto-client-pill-bg: rgba(216, 67, 21, 0.1);
            --gusto-client-pill-border: rgba(216, 67, 21, 0.28);
            --gusto-client-pill-ink: #b8370e;
            --gusto-client-btn-bg: #ffffff;
            --gusto-client-btn-ink: #1c1815;
            --gusto-client-btn-border: rgba(28, 24, 21, 0.16);
        }

        html,
        body {
            background-color: var(--gusto-client-bg) !important;
            color: var(--gusto-client-ink);
        }

        body.gusto-client-has-hero::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: url("{{ asset('front/assets/images/hero.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -2;
            pointer-events: none;
        }

        body.gusto-client-has-hero::after {
            content: "";
            position: fixed;
            inset: 0;
            background: var(--gusto-client-hero-overlay);
            z-index: -1;
            pointer-events: none;
            transition: background 0.2s ease;
        }

        .gusto-client-context-bar {
            background: var(--gusto-client-btn-bg);
            color: var(--gusto-client-btn-ink);
            border-bottom: 1px solid var(--gusto-client-btn-border);
            padding: 0.45rem 0;
            font-size: 0.85rem;
        }

        .gusto-table-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.28rem 0.7rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.8rem;
            background: var(--gusto-client-pill-bg);
            color: var(--gusto-client-pill-ink);
            border: 1px solid var(--gusto-client-pill-border);
        }

        .gusto-client-theme-btn {
            min-height: 38px;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: var(--gusto-client-btn-bg);
            color: var(--gusto-client-btn-ink);
            border: 1px solid var(--gusto-client-btn-border);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .gusto-client-theme-btn:hover {
            border-color: #e64a19;
        }

        html[data-theme="dark"] .gusto-client-has-hero main,
        html[data-theme="dark"] .gusto-client-has-hero section,
        html[data-theme="dark"] .gusto-client-has-hero .bb-section,
        html[data-theme="dark"] .gusto-client-has-hero .bb-bg-cream {
            background-color: transparent !important;
            color: var(--gusto-client-ink);
        }

        html[data-theme="dark"] .gusto-client-has-hero .bb-section-head__title,
        html[data-theme="dark"] .gusto-client-has-hero .bb-category-card,
        html[data-theme="dark"] .gusto-client-has-hero .bb-category-card__title,
        html[data-theme="dark"] .gusto-client-has-hero .bb-category-card__count {
            color: var(--gusto-client-ink) !important;
        }

        html[data-theme="dark"] .gusto-client-has-hero .bb-category-card__count {
            color: var(--gusto-client-muted) !important;
        }
    </style>

    @stack('styles')
</head>
<body class="gusto-client-has-hero">
    @php
        $numeroTableActif = $table->numero ?? session('table_numero');
        $jetonTableActif = $table->jeton_qr ?? session('table_jeton');
        $panierSession = session('gusto.panier', []);
        $nombreArticlesPanier = (int) collect($panierSession)->sum('quantite');
        $totalFcfaPanier = (int) collect($panierSession)->sum('sous_total');
    @endphp

    <div class="bb-topbar">
        <div class="container">
            <div class="bb-topbar__inner">
                <ul class="bb-topbar__list">
                    <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>42 Rue du Port, Quartier Maritime, Abidjan</li>
                    <li class="d-none d-md-inline-flex"><i class="bi bi-clock-fill" aria-hidden="true"></i>Ouvert aujourd'hui 11h00 - 23h00</li>
                </ul>
                <ul class="bb-topbar__list bb-topbar__list--secondary">
                    <li><i class="bi bi-telephone-fill" aria-hidden="true"></i><a href="tel:+2250102030405">+225 01 02 03 04 05</a></li>
                    <li><a href="mailto:contact@GUSTO.ci"><i class="bi bi-envelope-fill" aria-hidden="true"></i>contact@GUSTO.ci</a></li>
                </ul>
            </div>
        </div>
    </div>

    <header>
        @include('layouts.head-foot.headersclient', [
            'nombreArticlesPanier' => $nombreArticlesPanier,
            'totalFcfaPanier' => $totalFcfaPanier,
        ])

        <div class="gusto-client-context-bar">
            <div class="container d-flex align-items-center justify-content-between gap-2 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    @if (!empty($numeroTableActif))
                        <span class="gusto-table-badge">
                            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                            <span>Table {{ $numeroTableActif }}</span>
                        </span>
                        @if (!empty($jetonTableActif) && Route::has('client.menu.table'))
                            <a href="{{ route('client.menu.table', $jetonTableActif) }}" class="small text-decoration-none">
                                Menu de la table
                            </a>
                        @endif
                    @else
                        <span class="small">Scannez le QR code de votre table pour commander.</span>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    @stack('client-context-actions')

                    <button type="button"
                            id="gustoClientThemeToggle"
                            class="gusto-client-theme-btn"
                            title="Basculer mode jour / mode nuit"
                            aria-pressed="false">
                        <i class="bi bi-sun-fill" id="gustoClientThemeIcon" aria-hidden="true"></i>
                        <span id="gustoClientThemeLabel">Mode jour</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="container pt-3">
                <div class="alert alert-success mb-0" role="status">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container pt-3">
                <div class="alert alert-danger mb-0" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        @include('layouts.head-foot.footerclient')
    </footer>

    <script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/swiper-bundle.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/gsap.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/ScrollTrigger.min.js') }}" defer></script>
    <script src="{{ asset('front/assets/js/main.js') }}" defer></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        window.GustoClient = {
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            tableNumero: @json($numeroTableActif),
            tableJeton: @json($jetonTableActif)
        };

        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('gustoClientThemeToggle');
            const icon = document.getElementById('gustoClientThemeIcon');
            const label = document.getElementById('gustoClientThemeLabel');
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
                    localStorage.setItem('gusto_client_theme', next);
                } catch (e) {}
                syncThemeUi(next);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>