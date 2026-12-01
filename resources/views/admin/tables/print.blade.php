<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fiches QR Code Tables — GUSTO</title>
    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f4f1ea;
            color: #1c1815;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .print-toolbar {
            background: #181512;
            color: #faf5ec;
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .qr-sheet {
            background: #ffffff;
            border: 1px solid #d6cfc2;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .qr-sheet svg {
            max-width: 100%;
            height: auto;
        }
        .qr-url {
            font-size: 0.72rem;
            color: #57534e;
            word-break: break-all;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
            .container-fluid {
                padding: 0 !important;
            }
            .qr-sheet {
                border: 1px solid #cbd5e1;
                border-radius: 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar no-print">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-qr-code text-warning fs-5" aria-hidden="true"></i>
            <strong>Fiches QR Codes — Tables actives</strong>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.tables.index') }}" class="btn btn-sm btn-outline-light">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                Retour aux tables
            </a>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-warning fw-semibold">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>
                Imprimer
            </button>
        </div>
    </div>

    <div class="container-fluid py-4 px-3 px-md-4">
        @if ($tables->isEmpty())
            <div class="alert alert-secondary text-center my-4">
                Aucune table active à imprimer pour le moment.
            </div>
        @else
            <div class="row g-4">
                @foreach ($tables as $table)
                    <div class="col-6 col-md-4 col-lg-3">
                        <section class="qr-sheet">
                            <div>
                                <div class="text-uppercase fw-bold small text-secondary">GUSTO</div>
                                <h1 class="h5 fw-bold mb-1 mt-1">{{ $table->numero }}</h1>
                                <div class="small text-secondary">
                                    {{ $table->capacite }} {{ \Illuminate\Support\Str::plural('place', $table->capacite) }}
                                </div>
                            </div>

                            <div>
                                {!! $table->qr_svg !!}
                            </div>

                            <div class="w-100">
                                <div class="small fw-semibold mb-1">Scanner pour voir le menu</div>
                                <div class="qr-url font-monospace">{{ $table->qr_url }}</div>
                            </div>
                        </section>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>