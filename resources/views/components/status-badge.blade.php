@props([
    'status' => 'default',
    'label' => null,
])

@php
    $rawStatus = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $normalized = strtolower(trim($rawStatus));

    $variant = match ($normalized) {
        'en_attente', 'attente', 'nouvelle', 'pending', 'indisponible', 'inactive', 'desactive' => 'warning',
        'en_preparation', 'preparation', 'en_cours', 'preparing', 'occupee' => 'info',
        'pret', 'prete', 'ready', 'disponible', 'active', 'actif', 'paye', 'payee' => 'success',
        'servi', 'servie', 'served', 'livre', 'livree' => 'cream',
        'annule', 'annulee', 'cancelled', 'erreur', 'refuse' => 'danger',
        default => 'neutral',
    };

    $displayLabel = $label ?? ucfirst(str_replace(['_', '-'], ' ', $rawStatus));
@endphp

<span {{ $attributes->class(['gusto-badge', 'gusto-badge--' . $variant]) }}>
    <span class="gusto-badge__dot" aria-hidden="true"></span>
    <span>{{ $displayLabel }}</span>
</span>

@once
    @push('styles')
        <style>
            .gusto-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.28rem 0.68rem;
                border-radius: 999px;
                font-size: 0.78rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                line-height: 1.2;
                white-space: nowrap;
                border: 1px solid transparent;
            }

            .gusto-badge__dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background-color: currentColor;
            }

            .gusto-badge--warning {
                color: #f2b138;
                background: rgba(242, 177, 56, 0.14);
                border-color: rgba(242, 177, 56, 0.35);
            }

            .gusto-badge--info {
                color: #60a5fa;
                background: rgba(96, 165, 250, 0.14);
                border-color: rgba(96, 165, 250, 0.35);
            }

            .gusto-badge--success {
                color: #4ade80;
                background: rgba(74, 222, 128, 0.14);
                border-color: rgba(74, 222, 128, 0.35);
            }

            .gusto-badge--cream {
                color: #faf5ec;
                background: rgba(250, 245, 236, 0.14);
                border-color: rgba(250, 245, 236, 0.32);
            }

            .gusto-badge--danger {
                color: #ff7a59;
                background: rgba(230, 74, 25, 0.18);
                border-color: rgba(230, 74, 25, 0.45);
            }

            .gusto-badge--neutral {
                color: #c8bfb2;
                background: rgba(200, 191, 178, 0.12);
                border-color: rgba(200, 191, 178, 0.25);
            }
        </style>
    @endpush
@endonce