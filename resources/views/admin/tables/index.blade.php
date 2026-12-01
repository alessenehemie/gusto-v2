@extends('layouts.admin') {{-- Adapte ce nom si ton layout a un autre chemin, ex. admin.layouts.app --}}

@section('title', 'Tables & QR Codes')

@push('styles')
<style>
    .gusto-panel {
        background: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 16px;
        color: var(--gusto-ink);
    }

    .gusto-panel-muted {
        background: var(--gusto-surface-2);
        border: 1px solid var(--gusto-border);
        border-radius: 12px;
    }

    .gusto-text-muted {
        color: var(--gusto-muted);
    }

    .gusto-table-card {
        background: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 16px;
        padding: 1.25rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .gusto-table-card.is-highlighted {
        border-color: var(--gusto-gold);
        box-shadow: 0 0 0 2px rgba(242, 177, 56, 0.28), 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .gusto-qr-box {
        background: #ffffff;
        color: #111827;
        border: 1px solid var(--gusto-border);
        border-radius: 12px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 1rem 0;
    }

    .gusto-qr-box svg {
        max-width: 100%;
        height: auto;
        display: block;
    }

    .gusto-btn-accent {
        background: var(--gusto-accent);
        border: 1px solid var(--gusto-accent);
        color: #ffffff;
        font-weight: 600;
    }

    .gusto-btn-accent:hover,
    .gusto-btn-accent:focus {
        background: var(--gusto-accent-hover);
        border-color: var(--gusto-accent-hover);
        color: #ffffff;
    }

    .gusto-btn-ghost {
        background: var(--gusto-surface-2);
        border: 1px solid var(--gusto-border);
        color: var(--gusto-ink);
        font-weight: 600;
    }

    .gusto-btn-ghost:hover,
    .gusto-btn-ghost:focus {
        background: var(--gusto-surface);
        border-color: var(--gusto-gold);
        color: var(--gusto-ink);
    }

    .gusto-badge-new {
        background: rgba(242, 177, 56, 0.16);
        color: var(--gusto-gold);
        border: 1px solid rgba(242, 177, 56, 0.38);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
    }

    .gusto-badge-active {
        background: rgba(46, 160, 67, 0.16);
        color: #4ade80;
        border: 1px solid rgba(46, 160, 67, 0.35);
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
    }

    html[data-theme="light"] .gusto-badge-active {
        color: var(--gusto-ok);
    }

    .gusto-badge-inactive {
        background: var(--gusto-surface-2);
        color: var(--gusto-muted);
        border: 1px solid var(--gusto-border);
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
    }

    @media print {
        .admin-sidebar,
        .admin-topbar,
        .admin-footer,
        .no-print {
            display: none !important;
        }

        body.gusto-admin-body,
        .admin-shell,
        .admin-main {
            background: #ffffff !important;
            background-image: none !important;
            color: #111827 !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .gusto-table-card {
            background: #ffffff !important;
            color: #111827 !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .gusto-text-muted {
            color: #4b5563 !important;
        }
    }
</style>
@endpush

@push('header-actions')
    <div class="d-flex align-items-center gap-2 no-print">
        @if (\Illuminate\Support\Facades\Route::has('admin.tables.print'))
            <a href="{{ route('admin.tables.print') }}" class="btn btn-sm gusto-btn-ghost">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Fiches impression</span>
            </a>
        @endif

        <button type="button" onclick="window.print()" class="btn btn-sm gusto-btn-accent">
            <i class="bi bi-qr-code-scan me-1" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">Imprimer</span>
        </button>
    </div>
@endpush

@section('content')
    @if ($errors->any())
        <div class="admin-flash admin-flash--error no-print" role="alert">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                Veuillez vérifier les informations saisies :
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- Colonne gauche : création d'une table --}}
        <div class="col-12 col-lg-4 no-print">
            <div class="gusto-panel p-4" style="position: sticky; top: 5.25rem;">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-plus-circle-fill" style="color: var(--gusto-gold);" aria-hidden="true"></i>
                    <h2 class="h6 fw-bold mb-0">Ajouter une table</h2>
                </div>
                <p class="gusto-text-muted small mb-3">
                    La création génère automatiquement un jeton unique et son QR code SVG.
                </p>

                <form action="{{ route('admin.tables.store') }}" method="POST" class="d-flex flex-column gap-3">
                    @csrf

                    <div>
                        <label for="numero" class="form-label small fw-semibold mb-1">
                            Numéro / libellé de la table
                        </label>
                        <input type="text"
                               id="numero"
                               name="numero"
                               value="{{ old('numero') }}"
                               placeholder="Ex. T01, Table 5, Terrasse A"
                               required
                               class="form-control">
                    </div>

                    <div>
                        <label for="capacite" class="form-label small fw-semibold mb-1">
                            Capacité (nombre de places)
                        </label>
                        <input type="number"
                               id="capacite"
                               name="capacite"
                               value="{{ old('capacite', 4) }}"
                               min="1"
                               max="50"
                               required
                               class="form-control">
                    </div>

                    <div class="gusto-panel-muted p-3 d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <label for="actif" class="form-check-label small fw-semibold d-block mb-0">
                                Table active
                            </label>
                            <span class="gusto-text-muted" style="font-size: 0.78rem;">
                                Permet aux clients d'ouvrir le menu au scan
                            </span>
                        </div>
                        <input type="checkbox"
                               id="actif"
                               name="actif"
                               value="1"
                               {{ old('actif', '1') ? 'checked' : '' }}
                               class="form-check-input m-0"
                               style="width: 1.15rem; height: 1.15rem;">
                    </div>

                    <button type="submit" class="btn gusto-btn-accent w-100 py-2">
                        <i class="bi bi-qr-code me-1" aria-hidden="true"></i>
                        Créer la table et générer le QR code
                    </button>
                </form>
            </div>
        </div>

        {{-- Colonne droite : liste des tables et QR codes SVG --}}
        <div class="col-12 col-lg-8">
            @if ($tables->isEmpty())
                <div class="gusto-panel p-5 text-center">
                    <i class="bi bi-qr-code fs-1 gusto-text-muted d-block mb-2" aria-hidden="true"></i>
                    <h2 class="h6 fw-bold mb-1">Aucune table configurée</h2>
                    <p class="gusto-text-muted small mb-0">
                        Ajoutez une table à gauche pour générer son premier QR code SVG.
                    </p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($tables as $table)
                        @php
                            $estNouvelle = isset($highlightedTableId) && (int) $highlightedTableId === (int) $table->id;
                        @endphp

                        <div class="col-12 col-md-6">
                            <article id="table-{{ $table->id }}"
                                     class="gusto-table-card {{ $estNouvelle ? 'is-highlighted' : '' }}">
                                <div>
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <h2 class="h6 fw-bold mb-0">{{ $table->numero }}</h2>
                                                @if ($estNouvelle)
                                                    <span class="gusto-badge-new no-print">Nouvelle</span>
                                                @endif
                                            </div>
                                            <div class="gusto-text-muted small mt-1">
                                                <i class="bi bi-people me-1" aria-hidden="true"></i>{{ $table->capacite }} {{ \Illuminate\Support\Str::plural('place', $table->capacite) }}
                                                <span class="mx-1">·</span>
                                                <span class="font-monospace small">{{ $table->jeton_qr }}</span>
                                            </div>
                                        </div>

                                        <span class="{{ $table->actif ? 'gusto-badge-active' : 'gusto-badge-inactive' }}">
                                            {{ $table->actif ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>

                                    {{-- QR Code SVG --}}
                                    <div class="gusto-qr-box" aria-label="QR code de la table {{ $table->numero }}">
                                        {!! $table->qr_svg !!}
                                    </div>

                                    {{-- URL menu client --}}
                                    <div class="no-print mb-3">
                                        <label for="qr-url-{{ $table->id }}" class="form-label gusto-text-muted mb-1" style="font-size: 0.76rem;">
                                            Lien d'accès menu client
                                        </label>
                                        <div class="input-group input-group-sm">
                                            <input id="qr-url-{{ $table->id }}"
                                                   type="text"
                                                   readonly
                                                   value="{{ $table->qr_url }}"
                                                   onclick="this.select()"
                                                   class="form-control font-monospace"
                                                   style="font-size: 0.76rem;">
                                            <button type="button"
                                                    onclick="copierUrlTable('qr-url-{{ $table->id }}', this)"
                                                    class="btn gusto-btn-ghost">
                                                <i class="bi bi-clipboard me-1" aria-hidden="true"></i>
                                                <span>Copier</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Actions table --}}
                                <div class="no-print d-flex flex-wrap gap-2 pt-2" style="border-top: 1px solid var(--gusto-border);">
                                    @if (\Illuminate\Support\Facades\Route::has('admin.tables.qr.svg'))
                                        <a href="{{ route('admin.tables.qr.svg', $table) }}"
                                           class="btn btn-sm gusto-btn-accent flex-grow-1">
                                            <i class="bi bi-download me-1" aria-hidden="true"></i>
                                            Télécharger .svg
                                        </a>
                                    @endif

                                    @if (\Illuminate\Support\Facades\Route::has('admin.tables.regenerer-qr'))
                                        <form action="{{ route('admin.tables.regenerer-qr', $table) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    onclick="return confirm('Régénérer le QR code de {{ addslashes($table->numero) }} ? L\'ancien QR code ne sera plus valide.')"
                                                    class="btn btn-sm gusto-btn-ghost"
                                                    title="Régénérer le jeton QR">
                                                <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>
                                                Régénérer
                                            </button>
                                        </form>
                                    @endif

                                    @if (\Illuminate\Support\Facades\Route::has('admin.tables.destroy'))
                                        <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Supprimer définitivement la table {{ addslashes($table->numero) }} et son QR code ? Cette action est irréversible.')"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer la table et son QR code">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function copierUrlTable(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;

        input.select();
        input.setSelectionRange(0, input.value.length);

        const labelSpan = btn.querySelector('span');
        const originalText = labelSpan ? labelSpan.textContent : btn.textContent;

        const confirmer = () => {
            if (labelSpan) {
                labelSpan.textContent = 'Copié';
            } else {
                btn.textContent = 'Copié';
            }
            setTimeout(() => {
                if (labelSpan) {
                    labelSpan.textContent = originalText;
                } else {
                    btn.textContent = originalText;
                }
            }, 1500);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(input.value).then(confirmer).catch(() => {
                document.execCommand('copy');
                confirmer();
            });
        } else {
            document.execCommand('copy');
            confirmer();
        }
    }

    @if (!empty($highlightedTableId))
        document.addEventListener('DOMContentLoaded', function () {
            const target = document.getElementById('table-{{ (int) $highlightedTableId }}');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    @endif
</script>
@endpush