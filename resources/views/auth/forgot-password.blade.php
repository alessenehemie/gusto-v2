<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mot de passe oublié — GUSTO</title>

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
            max-width: 430px;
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

        .form-control {
            background-color: var(--gusto-surface-2);
            border-color: var(--gusto-border);
            color: var(--gusto-ink);
            min-height: 44px;
        }

        .form-control:focus {
            background-color: var(--gusto-surface-2);
            border-color: var(--gusto-accent);
            color: var(--gusto-ink);
            box-shadow: 0 0 0 0.2rem rgba(230, 74, 25, 0.25);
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
    </style>
</head>
<body>
    <div class="gusto-auth-card">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <a href="{{ url('/') }}" class="gusto-auth-brand">
                <span class="gusto-auth-badge"><i class="bi bi-fire" aria-hidden="true"></i></span>
                <span>GUSTO</span>
            </a>
            <a href="{{ route('login') }}" class="text-decoration-none small" style="color: var(--gusto-muted);">
                ← Connexion
            </a>
        </div>

        <h1 class="h5 fw-bold mb-2">Mot de passe oublié</h1>
        <p class="small mb-4" style="color: var(--gusto-muted);">
            Indiquez votre adresse e-mail et nous vous enverrons un lien de réinitialisation pour choisir un nouveau mot de passe.
        </p>

        @if (session('status'))
            <div class="alert alert-success py-2 small mb-3" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Adresse e-mail</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-gusto px-4">
                    Envoyer le lien
                </button>
            </div>
        </form>
    </div>
</body>
</html>