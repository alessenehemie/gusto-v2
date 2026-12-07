@extends('layouts.serveur')

@section('title', 'Poste Salle')

@push('header-actions')
    <x-notification-bell
        :count="$notificationsCount ?? 0"
        :items="$notificationsItems ?? []"
        :feed-url="Route::has('serveur.notifications.feed') ? route('serveur.notifications.feed') : null"
        :mark-read-url="Route::has('serveur.notifications.read') ? route('serveur.notifications.read') : null"
    />
@endpush

@push('styles')
<style>
    .serveur-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .serveur-kpi-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
    }

    .serveur-kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gusto-muted);
        margin-bottom: 0.35rem;
    }

    .serveur-kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--gusto-ink);
        line-height: 1.15;
    }

    .serveur-section-title {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gusto-muted);
        margin-bottom: 0.85rem;
    }

    .serveur-orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1rem;
    }

    .serveur-empty-box {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.5rem;
        text-align: center;
        color: var(--gusto-muted);
    }

    .serveur-btn-serve {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        border-radius: 10px;
        border: none;
        background-color: var(--gusto-accent);
        color: #fff;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
    }

    .serveur-btn-serve:hover {
        background-color: var(--gusto-accent-hover);
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1 fw-bold">Service en salle</h1>
            <p class="mb-0 small" style="color: var(--gusto-muted);">
                Suivi des tables, validation ou refus des commandes et service à table.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="button"
                    id="btn-activer-alertes"
                    class="btn btn-sm btn-outline-light"
                    style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                <i class="bi bi-bell" aria-hidden="true"></i>
                <span id="texte-btn-alertes">Activer les alertes</span>
            </button>

            @if (Route::has('serveur.tables.index'))
                <a href="{{ route('serveur.tables.index') }}" class="btn btn-sm btn-outline-light" style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                    <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                    <span>Tables</span>
                </a>
            @endif
            @if (Route::has('serveur.commandes.index'))
                <a href="{{ route('serveur.commandes.index') }}" class="btn btn-sm btn-outline-light" style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>Toutes les commandes</span>
                </a>
            @endif
        </div>
    </div>

    <div id="message-alertes" class="alert alert-warning py-2 px-3 small rounded-3 mb-3 d-none"></div>

    @if ($errors->any())
        <div class="serveur-flash serveur-flash--error mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="serveur-kpi-grid">
        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Tables actives</div>
            <div id="kpi-tables-actives" class="serveur-kpi-value">{{ $tablesActives ?? 0 }}</div>
        </div>

        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Commandes en cours</div>
            <div id="kpi-commandes-en-cours" class="serveur-kpi-value">{{ $commandesEnCours ?? 0 }}</div>
        </div>

        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Plats prêts à servir</div>
            <div id="kpi-plats-prets" class="serveur-kpi-value" style="color: var(--gusto-gold);">{{ $platsPrets ?? 0 }}</div>
        </div>
    </div>

    <h2 class="serveur-section-title">Commandes actives</h2>

    @php
        $commandesList = $commandes ?? collect();
    @endphp

    <div id="serveur-orders-container">
        @if ($commandesList->isNotEmpty())
            <div id="serveur-orders-grid" class="serveur-orders-grid">
                @foreach ($commandesList as $commande)
                    @php
                        $statutEnum = $commande->statut instanceof \App\Enums\StatutCommande
                            ? $commande->statut
                            : \App\Enums\StatutCommande::tryFrom((string) ($commande->statut ?? ''));
                        $refCommande = $commande->code_suivi ?? $commande->numero ?? $commande->id;
                    @endphp

                    <x-order-card :commande="$commande" :show-table="true" :show-allergens="true">
                        <x-slot:actions>
                            <div class="d-flex flex-wrap align-items-center gap-2 w-100">
                                @if ($statutEnum?->peutPasserA(\App\Enums\StatutCommande::Validee) && Route::has('serveur.commandes.valider'))
                                    <button type="button"
                                            class="btn btn-sm btn-success"
                                            style="border-radius: 10px; font-weight: 700;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#gusto-confirm-modal"
                                            data-confirm-title="Valider la commande"
                                            data-confirm-message="Confirmer la validation de la commande #{{ $refCommande }} ?"
                                            data-confirm-submit="Valider"
                                            data-confirm-action="{{ route('serveur.commandes.valider', $commande) }}">
                                        <i class="bi bi-check2" aria-hidden="true"></i>
                                        <span>Valider</span>
                                    </button>
                                @endif

                                @if ($statutEnum?->peutPasserA(\App\Enums\StatutCommande::Servie) && Route::has('serveur.commandes.servir'))
                                    <button type="button"
                                            class="serveur-btn-serve"
                                            data-bs-toggle="modal"
                                            data-bs-target="#gusto-confirm-modal"
                                            data-confirm-title="Marquer comme servie"
                                            data-confirm-message="Confirmer que la commande #{{ $refCommande }} a bien été servie à table ?"
                                            data-confirm-submit="Servir"
                                            data-confirm-action="{{ route('serveur.commandes.servir', $commande) }}">
                                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                        <span>Servir</span>
                                    </button>
                                @endif

                                @if ($statutEnum?->peutPasserA(\App\Enums\StatutCommande::Refusee) && Route::has('serveur.commandes.refuser'))
                                    <form method="POST"
                                          action="{{ route('serveur.commandes.refuser', $commande) }}"
                                          class="d-flex flex-wrap align-items-center gap-1 flex-grow-1 m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text"
                                               name="motif_refus"
                                               maxlength="255"
                                               required
                                               placeholder="Motif du refus..."
                                               aria-label="Motif du refus pour la commande #{{ $refCommande }}"
                                               class="form-control form-control-sm flex-grow-1"
                                               style="min-width: 150px; border-radius: 10px;">
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                style="border-radius: 10px; font-weight: 700;">
                                            <i class="bi bi-x-circle" aria-hidden="true"></i>
                                            <span>Refuser</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </x-slot:actions>
                    </x-order-card>
                @endforeach
            </div>
        @else
            <div id="serveur-empty-box" class="serveur-empty-box">
                Aucune commande active en salle pour le moment.
            </div>
        @endif
    </div>

    <x-confirm-modal
        id="gusto-confirm-modal"
        title="Confirmer l’action"
        message="Êtes-vous sûr de vouloir continuer ?"
        confirm-label="Confirmer"
        cancel-label="Annuler"
        method="PATCH"
        :danger="false"
    />
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnAlertes = document.getElementById('btn-activer-alertes');
        const texteBtnAlertes = document.getElementById('texte-btn-alertes');
        const messageAlertes = document.getElementById('message-alertes');

        let audioCtx = null;
        let audioPret = false;

        const debloquerAudio = () => {
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                if (!audioCtx) audioCtx = new AudioContextClass();
                if (audioCtx.state === 'suspended') audioCtx.resume();
                audioPret = true;
            } catch (_) {}
        };

        document.addEventListener('pointerdown', debloquerAudio, { once: true });

        const jouerSon = () => {
            if (!audioCtx || !audioPret) return;
            try {
                const t0 = audioCtx.currentTime;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(987.77, t0);
                osc.frequency.setValueAtTime(1318.51, t0 + 0.14);

                gain.gain.setValueAtTime(0.001, t0);
                gain.gain.linearRampToValueAtTime(0.12, t0 + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.001, t0 + 0.36);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(t0);
                osc.stop(t0 + 0.38);
            } catch (_) {}
        };

        const mettreAJourBouton = () => {
            if (!btnAlertes || !texteBtnAlertes) return;

            if (!('Notification' in window)) {
                texteBtnAlertes.textContent = 'Son activé';
                return;
            }

            if (Notification.permission === 'granted') {
                texteBtnAlertes.textContent = 'Alertes activées';
                btnAlertes.classList.remove('btn-outline-light');
                btnAlertes.classList.add('btn-success', 'text-white');
                messageAlertes?.classList.add('d-none');
            } else if (Notification.permission === 'denied') {
                texteBtnAlertes.textContent = 'Notifications bloquées';
                if (messageAlertes) {
                    messageAlertes.textContent = 'Les notifications sont bloquées dans votre navigateur. Ouvrez les paramètres du site pour les autoriser.';
                    messageAlertes.classList.remove('d-none');
                }
            }
        };

        btnAlertes?.addEventListener('click', async () => {
            debloquerAudio();
            jouerSon();

            if ('Notification' in window) {
                if (Notification.permission === 'default') {
                    try {
                        await Notification.requestPermission();
                    } catch (_) {}
                }
            } else if (messageAlertes) {
                messageAlertes.textContent = 'Votre navigateur ne supporte pas les notifications système, mais le son est activé.';
                messageAlertes.classList.remove('d-none');
            }

            mettreAJourBouton();
        });

        mettreAJourBouton();

        const envoyerAlerteServeur = (titre, message) => {
            jouerSon();
            if ('Notification' in window && Notification.permission === 'granted') {
                try {
                    new Notification(titre, { body: message });
                } catch (_) {}
            }
        };

        if (!window.Echo) return;

        window.Echo.channel('serveur.commandes')
            .listen('.NouvelleCommandeCreee', (event) => {
                const ordersCountEl = document.getElementById('kpi-commandes-en-cours');
                if (ordersCountEl) {
                    const current = parseInt(ordersCountEl.textContent || '0', 10) || 0;
                    ordersCountEl.textContent = String(current + 1);
                }

                const ref = event?.code_suivi || event?.commande?.code_suivi || event?.id || '';
                envoyerAlerteServeur(
                    'Nouvelle commande en salle',
                    ref ? 'Commande #' + ref + ' reçue' : 'Une nouvelle commande vient d’arriver'
                );

                const modalOpen = document.querySelector('.modal.show');
                if (!modalOpen) {
                    window.location.reload();
                }
            })
            .listen('.StatutCommandeMisAJour', (event) => {
                const statut = event?.statut || event?.commande?.statut;
                if (statut === 'prete') {
                    const ref = event?.code_suivi || event?.commande?.code_suivi || event?.id || '';
                    envoyerAlerteServeur(
                        'Plat prêt à servir',
                        ref ? 'Commande #' + ref + ' prête en cuisine' : 'Une commande est prête'
                    );
                }

                const modalOpen = document.querySelector('.modal.show');
                if (!modalOpen) {
                    window.location.reload();
                }
            });
    });
</script>
@endpush