@props([
    'commande',
    'showTable' => true,
    'showAllergens' => true,
])

@php
    $tableRelation = $commande->tableRestaurant ?? ($commande->table ?? null);
    $tableId = $commande->table_restaurant_id ?? ($commande->table_id ?? null);

    $codePrincipal = $commande->code_suivi ?? ($commande->numero ?? ($commande->id ?? '—'));
    $idInterne = $commande->id ?? null;

    $tableLabel = $tableRelation->numero
        ?? $tableRelation->nom
        ?? ($tableId ? 'Table #' . $tableId : 'Table');
    $statut = $commande->statut ?? 'en_attente';
    $createdAt = $commande->created_at ?? null;
    $commentaire = $commande->commentaire ?? null;
    $lignes = $commande->lignes ?? ($commande->items ?? ($commande->plats ?? collect()));
    $totalFcfa = $commande->total ?? ($commande->total_fcfa ?? ($commande->montant_total ?? null));
@endphp

<article {{ $attributes->class(['gusto-order-card']) }}>
    <div class="gusto-order-card__header">
        <div>
            <div class="gusto-order-card__top-row">
                <span class="gusto-order-card__code">#{{ $codePrincipal }}</span>
                @if (!is_null($idInterne) && (string) $codePrincipal !== (string) $idInterne)
                    <span class="gusto-order-card__id">#{{ $idInterne }}</span>
                @endif
                @if ($showTable)
                    <span class="gusto-order-card__table">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <span>{{ $tableLabel }}</span>
                    </span>
                @endif
            </div>

            @if ($createdAt)
                <div class="gusto-order-card__time">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span>
                        {{ \Illuminate\Support\Carbon::parse($createdAt)->timezone('Africa/Abidjan')->format('H:i') }}
                    </span>
                </div>
            @endif
        </div>

        <x-status-badge :status="$statut" />
    </div>

    <ul class="gusto-order-card__items">
        @forelse ($lignes as $ligne)
            @php
                $quantite = $ligne->quantite ?? ($ligne->pivot->quantite ?? 1);
                $nomPlat = $ligne->plat->nom ?? ($ligne->nom ?? ($ligne->designation ?? 'Plat'));

                $rawAllergenes = $ligne->plat->allergenes ?? ($ligne->allergenes ?? []);
                if (is_string($rawAllergenes)) {
                    $allergenes = collect(explode(',', $rawAllergenes))
                        ->map(fn ($item) => trim((string) $item))
                        ->filter()
                        ->values()
                        ->all();
                } elseif (is_iterable($rawAllergenes)) {
                    $allergenes = collect($rawAllergenes)
                        ->map(fn ($item) => is_object($item) ? ($item->nom ?? ($item->libelle ?? '')) : $item)
                        ->map(fn ($item) => trim((string) $item))
                        ->filter()
                        ->values()
                        ->all();
                } else {
                    $allergenes = [];
                }
            @endphp
            <li class="gusto-order-card__item">
                <div class="gusto-order-card__item-main">
                    <span class="gusto-order-card__qty">{{ $quantite }}×</span>
                    <span class="gusto-order-card__name">{{ $nomPlat }}</span>
                </div>

                @if ($showAllergens && count($allergenes) > 0)
                    <div class="gusto-order-card__allergens">
                        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                        <span>Allergènes : {{ implode(', ', $allergenes) }}</span>
                    </div>
                @endif
            </li>
        @empty
            <li class="gusto-order-card__empty">Aucun article listé sur cette commande.</li>
        @endforelse
    </ul>

    @if (!empty($commentaire))
        <div class="gusto-order-card__note">
            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            <span>{{ \Illuminate\Support\Str::limit($commentaire, 200) }}</span>
        </div>
    @endif

    @if (!is_null($totalFcfa) || isset($actions))
        <div class="gusto-order-card__footer">
            @if (!is_null($totalFcfa))
                <div class="gusto-order-card__total">
                    {{ number_format((int) $totalFcfa, 0, ',', ' ') }} FCFA
                </div>
            @else
                <div></div>
            @endif

            @if (isset($actions))
                <div class="gusto-order-card__actions">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif
</article>

@once
    @push('styles')
        <style>
            .gusto-order-card {
                background: var(--gusto-surface, #1e1b18);
                border: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                border-radius: 14px;
                padding: 1rem;
                display: flex;
                flex-direction: column;
                gap: 0.85rem;
            }

            .gusto-order-card__header {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 0.75rem;
            }

            .gusto-order-card__top-row {
                display: flex;
                align-items: center;
                gap: 0.55rem;
                flex-wrap: wrap;
            }

            .gusto-order-card__code {
                font-weight: 800;
                font-size: 1.05rem;
                color: var(--gusto-cream, #faf5ec);
            }

            .gusto-order-card__id {
                font-size: 0.82rem;
                font-weight: 700;
                color: var(--gusto-muted, #b5aca0);
            }

            .gusto-order-card__table {
                display: inline-flex;
                align-items: center;
                gap: 0.3rem;
                font-size: 0.85rem;
                font-weight: 700;
                color: var(--gusto-gold, #f2b138);
                background: rgba(242, 177, 56, 0.12);
                padding: 0.2rem 0.55rem;
                border-radius: 8px;
            }

            .gusto-order-card__time {
                margin-top: 0.3rem;
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.8rem;
                color: var(--gusto-muted, #b5aca0);
            }

            .gusto-order-card__items {
                list-style: none;
                margin: 0;
                padding: 0.75rem 0;
                border-top: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                border-bottom: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                display: flex;
                flex-direction: column;
                gap: 0.55rem;
            }

            .gusto-order-card__item-main {
                display: flex;
                align-items: baseline;
                gap: 0.5rem;
                font-size: 0.96rem;
            }

            .gusto-order-card__qty {
                font-weight: 800;
                color: var(--gusto-accent, #e64a19);
                min-width: 1.8rem;
            }

            .gusto-order-card__name {
                font-weight: 600;
                color: var(--gusto-ink, #f7f2e8);
            }

            .gusto-order-card__allergens {
                margin-top: 0.2rem;
                padding-left: 2.3rem;
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.8rem;
                font-weight: 600;
                color: #ff9472;
            }

            .gusto-order-card__empty {
                font-size: 0.88rem;
                color: var(--gusto-muted, #b5aca0);
            }

            .gusto-order-card__note {
                display: flex;
                align-items: flex-start;
                gap: 0.5rem;
                padding: 0.65rem 0.75rem;
                border-radius: 10px;
                background: rgba(242, 177, 56, 0.08);
                border: 1px solid rgba(242, 177, 56, 0.22);
                color: var(--gusto-cream, #faf5ec);
                font-size: 0.86rem;
            }

            .gusto-order-card__footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                flex-wrap: wrap;
            }

            .gusto-order-card__total {
                font-weight: 800;
                font-size: 1rem;
                color: var(--gusto-cream, #faf5ec);
            }

            .gusto-order-card__actions {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .gusto-order-card__actions button,
            .gusto-order-card__actions a {
                min-height: 44px;
            }
        </style>
    @endpush
@endonce