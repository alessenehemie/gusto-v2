<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vérification de l'e-mail — GUSTO</title>

    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('front/assets/css/fonts.css') }}">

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