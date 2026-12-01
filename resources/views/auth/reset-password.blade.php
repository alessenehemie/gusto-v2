<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Réinitialisation du mot de passe — GUSTO</title>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/responsive.css') }}">

    <style>
        :root {
            --gusto-bg: #13110f;
            --gusto-surface: #1d1915;
            --gusto-surface-2: #27221d;
            --gusto-ink: #f7f2e8;
            --gusto-muted: #b4aba0;
            --gusto-border: rgba(250, 245, 236, 0.14);
            --gusto-accent: #e64a19;
            --gusto-accent-hover: #c83b10;
            --gusto-gold: #f2b138;
        }

        body.gusto-auth-body {
            margin: 0;
            min-height: 100vh;
            background: var(--gusto-bg);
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
            color: var(--gusto-ink);
            background-image: url("{{ asset('front/assets/images/restaurant-hero-dish.webp') }}");
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .gusto-auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(16, 13, 10, 0.86), rgba(34, 24, 15, 0.76));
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
            color: var(--gusto-ink);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
        }

        .gusto-auth-brand__badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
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
            color: var(--gusto-muted);
            margin-bottom: 0.9rem;
        }

        .gusto-auth-hero__title {
            font-size: clamp(2.4rem, 4vw, 3.6rem);
            line-height: 1.06;
            font-weight: 700;
            margin-bottom: 1.1rem;
            color: var(--gusto-ink);
        }

        .gusto-auth-hero__title em {
            font-style: italic;
            color: var(--gusto-gold);
        }

        .gusto-auth-hero__text {
            max-width: 44ch;
            color: var(--gusto-muted);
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
            color: var(--gusto-muted);
        }

        .gusto-auth-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--gusto-bg);
        }

        .gusto-auth-box {
            width: 100%;
            max-width: 420px;
            background: var(--gusto-surface);
            border: 1px solid var(--gusto-border);
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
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
            font-size: 2rem;
            line-height: 1.15;
            font-weight: 700;
            margin-bottom: 0.6rem;
            color: var(--gusto-ink);
        }

        .gusto-auth-subtitle {
            color: var(--gusto-muted);
            font-size: 0.92rem;
            line-height: 1.5;
            margin-bottom: 1.75rem;
        }

        .gusto-input-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gusto-ink);
            margin-bottom: 0.45rem;
        }

        .gusto-input {
            width: 100%;
            padding: 0.72rem 0.9rem;
            min-height: 44px;
            border: 1px solid var(--gusto-border);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--gusto-ink);
            background: var(--gusto-surface-2);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .gusto-input::placeholder {
            color: var(--gusto-muted);
            opacity: 0.7;
        }

        .gusto-input:focus {
            outline: none;
            background: var(--gusto-surface-2);
            border-color: var(--gusto-accent);
            box-shadow: 0 0 0 3px rgba(230, 74, 25, 0.22);
        }

        .gusto-submit-btn {
            background: var(--gusto-accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.68rem 1.4rem;
            min-height: 44px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .gusto-submit-btn:hover,
        .gusto-submit-btn:focus {
            background: var(--gusto-accent-hover);
        }

        .gusto-auth-footer {
            margin-top: 2.25rem;
            text-align: center;
            font-size: 0.78rem;
            color: var(--gusto-muted);
            margin-bottom: 0;
        }

        @media (max-width: 991.98px) {
            .gusto-auth-split {
                grid-template-columns: 1fr;
            }
            .gusto-auth-visual {
                min-height: 260px;
                padding: 1.75rem;
            }
            .gusto-auth-form-side {
                padding: 2rem 1.25rem;
            }
            .gusto-auth-box {
                padding: 1.75rem 1.35rem;
            }
        }
    </style>
</head>
<body class="gusto-auth-body">
    <div class="gusto-auth-split">
        <aside class="gusto-auth-visual" aria-label="Présentation GUSTO">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <a href="{{ url('/') }}" class="gusto-auth-brand">
                    <span class="gusto-auth-brand__badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                    <span>GUSTO</span>
                </a>
                <a href="{{ url('/') }}" class="text-decoration-none small" style="color: var(--gusto-muted);">
                    ← Vitrine
                </a>
            </div>

            <div class="my-auto py-4">
                <p class="gusto-auth-hero__eyebrow">Nouveau mot de passe</p>
                <h1 class="gusto-auth-hero__title">Reprenez la main <em>en toute sérénité</em>.</h1>
                <p class="gusto-auth-hero__text">
                    Définissez un nouveau mot de passe sécurisé pour accéder à votre espace équipe GUSTO.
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
                <h2 class="gusto-auth-title">Réinitialiser le mot de passe</h2>
                <p class="gusto-auth-subtitle">
                    Saisissez votre adresse e-mail puis choisissez votre nouveau mot de passe.
                </p>

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="gusto-input-label">Adresse e-mail</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email', $request->email) }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@gusto.ci"
                            class="gusto-input @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="gusto-input-label">Nouveau mot de passe</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••••••"
                            class="gusto-input @error('password') is-invalid @enderror"
                        >
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="gusto-input-label">Confirmer le mot de passe</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••••••"
                            class="gusto-input @error('password_confirmation') is-invalid @enderror"
                        >
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                        <a href="{{ route('login') }}" class="small text-decoration-none" style="color: var(--gusto-muted);">
                            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Connexion
                        </a>

                        <button type="submit" class="gusto-submit-btn">
                            Réinitialiser
                        </button>
                    </div>
                </form>

                <p class="gusto-auth-footer">
                    &copy; {{ date('Y') }} GUSTO · Accès réservé à l'équipe
                </p>
            </div>
        </main>
    </div>
</body>
</html>