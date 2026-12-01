<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vérification de l'adresse e-mail — GUSTO</title>
    <title>Vérification de l'e-mail — GUSTO</title>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">

    <style>
        :root {
            --gusto-accent: #e64a19;
            --gusto-accent-hover: #c83b10;
            --gusto-cream: #faf5ec;
            --gusto-cream-card: #fffdf9;
            --gusto-ink: #171615;
            --gusto-muted: #6c6863;
            --gusto-border: #e3dacb;
        }

        body.gusto-auth-body {
            margin: 0;
            min-height: 100vh;
            background: var(--gusto-cream);
            color: var(--gusto-ink);
        }

        .gusto-auth-split {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 100vh;
        }

        .gusto-auth-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3rem;
            color: #fffaf2;
            background-image: url("{{ asset('front/assets/images/restaurant-hero-dish.webp') }}");
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .gusto-auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(24, 18, 12, 0.8), rgba(45, 31, 18, 0.68));
            z-index: 0;
        }

        .gusto-auth-visual > * {
            position: relative;
            z-index: 1;
        }

        .gusto-auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            color: #fffaf2;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
        }

        .gusto-auth-brand__badge {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--gusto-accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
        }

        .gusto-auth-hero__eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 250, 242, 0.8);
            margin-bottom: 0.9rem;
        }

        .gusto-auth-hero__title {
            font-size: clamp(2.5rem, 4vw, 3.8rem);
            line-height: 1.05;
            font-weight: 700;
            margin-bottom: 1.1rem;
            color: #fffaf2;
        }

        .gusto-auth-hero__title em {
            font-style: italic;
            color: #f2b138;
        }

        .gusto-auth-hero__text {
            max-width: 44ch;
            color: rgba(255, 250, 242, 0.88);
            font-size: 0.98rem;
            line-height: 1.55;
            margin-bottom: 0;
        }

        .gusto-auth-visual__footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: 0.78rem;
            color: rgba(255, 250, 242, 0.75);
        }

        .gusto-auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--gusto-cream);
        }

        .gusto-auth-box {
            width: 100%;
            max-width: 420px;
        }

        .gusto-auth-eyebrow {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--gusto-accent);
            margin-bottom: 0.65rem;
        }

        .gusto-auth-title {
            font-size: 2.1rem;
            line-height: 1.15;
            font-weight: 700;
            margin-bottom: 0.6rem;
            color: var(--gusto-ink);
        }

        .gusto-auth-subtitle {
            color: var(--gusto-muted);
            font-size: 0.92rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .gusto-submit-btn {
            background: var(--gusto-accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.65rem 1.3rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .gusto-submit-btn:hover {
            background: var(--gusto-accent-hover);
        }

        .gusto-logout-btn {
            background: transparent;
            border: none;
            padding: 0.25rem 0;
            font-size: 0.85rem;
            color: var(--gusto-muted);
            text-decoration: underline;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .gusto-logout-btn:hover {
            color: var(--gusto-ink);
        }

        .gusto-auth-footer {
            margin-top: 3.5rem;
            text-align: center;
            font-size: 0.75rem;
            color: #8c8780;
        }

        @media (max-width: 991.98px) {
            .gusto-auth-split {
                grid-template-columns: 1fr;
            }
            .gusto-auth-visual {
                min-height: 280px;
                padding: 1.75rem;
            }
            .gusto-auth-form-side {
                padding: 2.25rem 1.25rem;
            }
        }
    </style>
</head>
<body class="gusto-auth-body">
    <div class="gusto-auth-split">
        <aside class="gusto-auth-visual" aria-label="Présentation GUSTO">
            <a href="{{ url('/') }}" class="gusto-auth-brand">
                <span class="gusto-auth-brand__badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span>GUSTO</span>
            </a>

            <div class="my-auto py-4">
                <p class="gusto-auth-hero__eyebrow">Validation du compte</p>
                <h1 class="gusto-auth-hero__title">Plus qu'une <em>étape</em> pour commencer.</h1>
                <p class="gusto-auth-hero__text">
                    Confirmez votre adresse e-mail depuis le message envoyé dans votre boîte de réception afin d'activer votre accès.
                </p>
            </div>

            <div class="gusto-auth-visual__footer">
                <span>Abidjan, Côte d'Ivoire</span>
                <span>Fait avec soin — GUSTO</span>
            </div>
        </aside>

        <main class="gusto-auth-form-side">
            <div class="gusto-auth-box">
                <p class="gusto-auth-eyebrow">Espace équipe</p>
                <h2 class="gusto-auth-title">Vérifiez votre e-mail.</h2>
                <p class="gusto-auth-subtitle">
                    Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous venons de vous envoyer. Si vous ne l'avez pas reçu, nous vous en renverrons volontiers un autre.
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 small fw-semibold text-success">
                        Un nouveau lien de vérification a été envoyé à l'adresse e-mail indiquée lors de l'inscription.
                    </div>
                @endif

                <div class="d-flex align-items-center justify-content-between gap-3 pt-2">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <button type="submit" class="gusto-submit-btn">
                            Renvoyer l'e-mail de vérification
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="gusto-logout-btn">
                            Déconnexion
                        </button>
                    </form>
                </div>

                <p class="gusto-auth-footer">
                    &copy; {{ date('Y') }} GUSTO · Accès réservé à l'équipe
                </p>
            </div>
        </main>

    <style>
        :root {
            --gusto-bg: #13110f;
            --gusto-surface: #1f1b17;
            --gusto-surface-2: #28231e;
            --gusto-ink: #f7f2e8;
            --gusto-muted: #b4aba0;
            --gusto-border: rgba(250, 245, 236, 0.14);
            --gusto-accent: #e64a19;
            --gusto-accent-hover: #c83b10;
            --gusto-hero-bg: url("{{ asset('front/assets/images/hero.jpg') }}");
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--gusto-bg);
            background-image:
                linear-gradient(180deg, rgba(19, 17, 15, 0.68) 0%, rgba(19, 17, 15, 0.88) 100%),
                var(--gusto-hero-bg);
            background-size: cover;
            background-position: center;
            color: var(--gusto-ink);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .gusto-auth-card {
            width: 100%;
            max-width: 450px;
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .gusto-auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            color: var(--gusto-ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .gusto-auth-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--gusto-accent);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-gusto {
            background-color: var(--gusto-accent);
            border-color: var(--gusto-accent);
            color: #fff;
            font-weight: 600;
            min-height: 44px;
        }

        .btn-gusto:hover,
        .btn-gusto:focus {
            background-color: var(--gusto-accent-hover);
            border-color: var(--gusto-accent-hover);
            color: #fff;
        }

        .btn-link-muted {
            background: none;
            border: none;
            padding: 0;
            color: var(--gusto-muted);
            font-size: 0.875rem;
            text-decoration: underline;
            cursor: pointer;
        }

        .btn-link-muted:hover {
            color: var(--gusto-ink);
        }
    </style>
</head>
<body>
    <div class="gusto-auth-card">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ url('/') }}" class="gusto-auth-brand">
                <span class="gusto-auth-badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span>GUSTO</span>
            </a>
            <a href="{{ url('/') }}" class="text-decoration-none small" style="color: var(--gusto-muted);">
                ← Vitrine
            </a>
        </div>

        <h1 class="h5 fw-bold mb-2">Vérifiez votre adresse e-mail</h1>
        <p class="small mb-3" style="color: var(--gusto-muted);">
            Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous venons de vous envoyer. Si vous ne l'avez pas reçu, nous vous en renverrons un volontiers.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success py-2 small mb-3" role="status">
                Un nouveau lien de vérification a été envoyé à l'adresse e-mail indiquée lors de l'inscription.
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between gap-3 mt-4">
            <form method="POST" action="{{ route('verification.send') }}" class="m-0">
                @csrf

                <button type="submit" class="btn btn-gusto px-3">
                    Renvoyer l'e-mail
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf

                <button type="submit" class="btn-link-muted">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</body>
</html>